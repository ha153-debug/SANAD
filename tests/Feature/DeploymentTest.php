<?php

namespace Tests\Feature;

use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    private function settings(array $changes = []): void
    {
        config(['sanad.setup' => $changes + ['admin_email' => 'owner@example.org', 'admin_password' => 'a-long-test-value', 'demo' => true, 'sponsor_password' => 'another-long-value']]);
    }

    public function test_setup_creates_accounts_and_demo_records_once(): void
    {
        $this->settings();
        $this->artisan('sanad:setup')->assertSuccessful();
        $this->artisan('sanad:setup')->assertSuccessful();
        $this->assertSame(2, User::count());
        $this->assertSame(4, Orphan::count());
        $this->assertSame(2, Sponsorship::active()->count());

        $this->post('/login', ['email' => 'owner@example.org', 'password' => 'a-long-test-value'])->assertRedirect();
        foreach (['dashboard', 'orphans', 'sponsors', 'sponsorships', 'needs', 'aids', 'reports', 'assistant'] as $page) {
            $this->get('/'.$page)->assertOk();
        }
    }

    public function test_setup_refuses_missing_or_weak_values_without_printing_them(): void
    {
        foreach ([['admin_password' => 'weak-one'], ['admin_password' => null], ['admin_email' => 'not-an-email']] as $changes) {
            $this->settings($changes);
            $this->artisan('sanad:setup')->assertFailed()->doesntExpectOutputToContain('weak-one');
        }
        $this->assertSame(0, User::count());
    }

    public function test_forwarded_https_is_used_only_when_the_proxy_is_trusted(): void
    {
        $headers = ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'evil.example'];
        $this->get('/', $headers)->assertOk()->assertDontSee('https://localhost/sanad.css', false)->assertDontSee('evil.example');
        config(['trustedproxy.proxies' => '*']);
        $this->get('/', $headers)->assertOk()->assertSee('href="https://', false)->assertDontSee('evil.example');
    }
}
