<?php

namespace Tests\Feature;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->artisan('migrate')->assertSuccessful();
        $this->seed();
        $this->travelTo(now()->setDate(2026, 12, 30));
    }

    public function test_two_sponsors_are_isolated_for_all_portal_views(): void
    {
        $first = User::whereRole('sponsor')->firstOrFail();
        $second = User::factory()->create(['role' => 'sponsor']);
        $profile = $second->sponsor()->create(['phone' => '0000000001', 'status' => 'active']);
        $contracts = Sponsorship::orderBy('id')->get();
        $contracts[1]->update(['sponsor_id' => $profile->id]);
        Aid::where('orphan_id', $contracts[1]->orphan_id)->update(['sponsorship_id' => $contracts[1]->id]);

        foreach ([$first, $second] as $i => $account) {
            $this->flushSession();
            $this->actingAs($account);
            $own = $contracts[$i]->orphan_id;
            $other = $contracts[1 - $i]->orphan_id;
            foreach (['orphans', 'needs', 'aids', 'sponsorships'] as $page) {
                $response = $this->get('/sponsor/'.$page)->assertOk()
                    ->assertSeeText('OR-'.$own)->assertDontSeeText('OR-'.$other);
                $row = $response->viewData('rows')->first();
                $this->assertEmpty(array_intersect(['full_name', 'guardian_name', 'guardian_phone', 'notes', 'description'], array_keys($row->getAttributes())));
            }
            foreach (['dashboard', 'orphans/'.$own] as $page) {
                $response = $this->get('/sponsor/'.$page)->assertOk();
                foreach (Orphan::all() as $child) {
                    $response->assertDontSee($child->full_name)->assertDontSee($child->guardian_phone);
                }
            }
            $this->get('/sponsor/orphans/'.$other)->assertNotFound();
            $this->get('/orphans/'.$own)->assertForbidden();
            $this->get('/orphans/99999')->assertForbidden();
            $this->get('/reports')->assertForbidden();
        }
    }

    public function test_session_rotation_and_password_change_revocation(): void
    {
        $user = User::whereRole('sponsor')->firstOrFail();
        $user->update(['password' => 'sample-password']);
        $this->assertTrue(Hash::check('sample-password', $user->password));
        $this->get('/login');
        $id = session()->getId();
        $this->post('/login', ['email' => $user->email, 'password' => 'sample-password'])->assertRedirect('/sponsor/dashboard');
        $this->assertNotSame($id, session()->getId());
        $user->update(['password' => 'different-password']);
        $this->actingAs($user->fresh())->get('/sponsor/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_limits_and_generic_failures(): void
    {
        $credentials = ['email' => 'demo@example.test', 'password' => 'not-valid'];
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', $credentials)->assertSessionHasErrors('email')->assertSessionMissing('_old_input.password');
        }
        $this->post('/login', $credentials)->assertStatus(429)->assertHeader('Retry-After');
        $this->assertGuest();
    }

    public function test_csrf_is_checked_for_writes_including_login_and_logout(): void
    {
        // Laravel normally skips CSRF checks during automated tests.
        $this->app->instance(ValidateCsrfToken::class, new class($this->app, $this->app['encrypter']) extends ValidateCsrfToken
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });
        $this->post('/login')->assertStatus(419);
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $this->delete('/aids/1')->assertStatus(419);
        $this->assertDatabaseHas('aids', ['id' => 1]);
        $this->post('/logout')->assertStatus(419);
        $this->post('/logout', ['_token' => session()->token()])->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_output_is_escaped_and_text_is_stored_as_data(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $child = Orphan::firstOrFail();
        $text = "O'Neil & <b>مثال</b>";
        $this->put('/orphans/'.$child->id, ['full_name' => $text] + $child->toArray())->assertSessionHasNoErrors();
        $this->assertSame($text, $child->fresh()->full_name);
        $this->assertDatabaseCount('orphans', 2);
        foreach (['/orphans', '/orphans/'.$child->id, '/reports?report_type=orphans'] as $url) {
            $this->get($url)->assertOk()->assertSee($text)->assertDontSee($text, false);
        }
        $this->get('/reports?report_type=invalid')->assertSessionHasErrors('report_type');
    }

    public function test_mass_assignment_and_validation_boundaries(): void
    {
        $this->assertFalse((new User)->isFillable('role'));
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $profile = ['name' => 'Example', 'phone' => '123456789', 'email' => 'demo@example.test', 'status' => 'active', 'role' => 'admin', 'user_id' => 1];
        $this->post('/sponsors', $profile + ['password' => str_repeat('م', 40)])->assertSessionHasErrors('password');
        $this->post('/sponsors', $profile + ['password' => 'example-pass'])->assertSessionHasNoErrors();
        $created = User::whereEmail($profile['email'])->firstOrFail();
        $this->assertSame('sponsor', $created->role);
        $this->assertSame($created->id, $created->sponsor->user_id);
        $this->assertTrue(Hash::check('example-pass', $created->password));
        $this->post('/needs', ['orphan_id' => 9999])->assertSessionHasErrors('orphan_id');
        $this->post('/sponsorships', ['sponsor_id' => 9999])->assertSessionHasErrors('sponsor_id');
        $this->post('/orphans', ['birth_date' => '2099-01-01'])->assertSessionHasErrors('birth_date');
    }

    public function test_aid_cannot_keep_links_to_another_child(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $aid = Aid::whereNotNull('sponsorship_id')->firstOrFail();
        $need = Need::where('orphan_id', '!=', $aid->orphan_id)->firstOrFail();
        $data = ['orphan_id' => $need->orphan_id, 'aid_date' => '2026-01-01', 'type' => 'in_kind'];
        $this->put('/aids/'.$aid->id, $data + ['sponsorship_id' => $aid->sponsorship_id])->assertSessionHasErrors('sponsorship_id');
        $this->put('/aids/'.$aid->id, $data)->assertSessionHasErrors('sponsorship_id');
        $this->put('/aids/'.$aid->id, $data + ['sponsorship_id' => null])->assertSessionHasNoErrors();
        $this->assertNull($aid->fresh()->sponsorship_id);
    }

    public function test_disabled_sponsor_does_not_establish_a_session(): void
    {
        $user = User::whereRole('sponsor')->firstOrFail();
        $user->update(['password' => 'inactive-example']);
        $user->sponsor()->update(['status' => 'inactive']);
        $this->post('/login', ['email' => $user->email, 'password' => 'inactive-example'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/sponsor/dashboard')->assertRedirect('/login');
    }

    public function test_inconsistent_historical_aid_is_excluded_from_the_portal(): void
    {
        $aid = Aid::whereNotNull('sponsorship_id')->firstOrFail();
        $other = Orphan::where('id', '!=', $aid->orphan_id)->firstOrFail();
        $aid->update(['orphan_id' => $other->id]);
        $this->actingAs($aid->sponsorship->sponsor->user)
            ->get('/sponsor/aids')->assertOk()
            ->assertViewHas('rows', fn ($rows) => $rows->isEmpty());
    }

    public function test_session_ends_on_logout_and_csrf_token_changes(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $this->get('/dashboard')->assertOk();
        $id = session()->getId();
        $token = session()->token();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertNotSame($id, session()->getId());
        $this->assertNotSame($token, session()->token());
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_query_error_does_not_return_or_log_bound_values(): void
    {
        $this->assertFalse(config('app.debug'));
        $error = new QueryException('sqlite', 'select ?', ['private-example'], new \Exception('private-example'));
        Log::spy();
        $handler = app(ExceptionHandler::class);
        $handler->report($error);
        Log::shouldHaveReceived('error')->once()->with('database.query_failed', ['code' => $error->getCode()]);
        $response = $handler->render(request(), $error);
        $this->assertSame(500, $response->getStatusCode());
        $this->assertStringNotContainsString('private-example', $response->getContent());
    }

    public function test_headers_and_cookie_flags(): void
    {
        foreach (['/', '/login', '/missing'] as $path) {
            $response = $this->get($path);
            $response->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }
        $cookie = $this->get('/login')->getCookie(config('session.cookie'), false);
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax',$cookie->getSameSite());
    }
}
