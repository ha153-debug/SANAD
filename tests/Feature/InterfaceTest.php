<?php

namespace Tests\Feature;

use App\Models\Orphan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InterfaceTest extends TestCase
{
    public function test_admin_reports_and_portal_display_different_identity_fields(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->artisan('migrate')->assertSuccessful();
        $this->seed();
        $this->travelTo(now()->setDate(2026, 12, 30));

        $child = Orphan::firstOrFail();
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        foreach (['sponsorships', 'needs', 'aids'] as $report) {
            $this->get('/reports?report_type='.$report)->assertOk()
                ->assertSeeText($child->full_name)
                ->assertSee('aria-current="page"', false);
        }
        $this->get('/dashboard')->assertOk()->assertSeeText($child->full_name);
        $this->get('/reports?from_date=2099-01-01')->assertOk()->assertSeeText('لا توجد نتائج');
        $this->flushSession();
        $this->actingAs(User::whereRole('sponsor')->firstOrFail());
        $this->get('/sponsor/orphans')->assertOk()
            ->assertSeeText('OR-'.$child->id)
            ->assertDontSeeText($child->full_name)
            ->assertDontSeeText($child->guardian_phone)
            ->assertDontSee('href="'.url('reports').'"', false);
    }
}
