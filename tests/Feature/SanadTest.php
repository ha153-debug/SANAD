<?php

namespace Tests\Feature;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SanadTest extends TestCase
{
    private array $tables = ['orphans', 'sponsors', 'sponsorships', 'needs', 'aids'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->artisan('migrate')->assertSuccessful();
        $this->seed();

    }

    public function test_admin_crud()
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $this->get('/dashboard')->assertOk()->assertSee('الكفالات');
        $this->get('/reports')->assertOk();
        $entries = [
            'orphans' => ['full_name' => 'Test Child', 'guardian_name' => 'Parent', 'guardian_phone' => '0591234567', 'gender' => 'female', 'area' => 'Gaza', 'status' => 'active', 'birth_date' => '2017-03-01'],
            'sponsors' => ['name' => 'Test Sponsor', 'email' => 'test@sanad.test', 'password' => 'example-pass', 'phone' => '0591234567', 'status' => 'active', 'role' => 'admin'],
            'sponsorships' => ['type' => 'monthly', 'amount' => '100', 'start_date' => '2020-01-01', 'status' => 'active'],
            'needs' => ['type' => 'medical', 'priority' => 'high', 'status' => 'pending', 'description' => 'Private', 'reported_at' => '2020-02-01'],
            'aids' => ['type' => 'cash', 'value' => '100', 'aid_date' => '2020-03-01', 'notes' => 'Secret'],
        ];
        $changes = ['orphans' => ['area' => 'New'], 'sponsors' => ['phone' => '0590000000'], 'sponsorships' => ['amount' => 250], 'needs' => ['priority' => 'low'], 'aids' => ['value' => 75]];
        $ids = [];
        foreach ($entries as $table => $data) {
            $url = '/'.$table;
            $this->get($url)->assertOk();
            $this->get($url.'/create')->assertOk()->assertSee('_token');
            $this->post($url)->assertSessionHasErrors();
            if (isset($ids['sponsors'])) {
                $data['orphan_id'] = $ids['orphans'];
            }
            if ($table === 'sponsorships') {
                $data['sponsor_id'] = $ids['sponsors'];
            }
            if ($table === 'aids') {
                $data['sponsorship_id'] = $ids['sponsorships'];
                $data['need_id'] = $ids['needs'];
                $this->post($url, ['orphan_id' => 1] + $data)->assertSessionHasErrors(['need_id', 'sponsorship_id']);
                $this->post($url, ['value' => null] + $data)->assertSessionHasErrors('value');
            }
            $count = DB::table($table)->count();
            $this->post($url, $data)->assertSessionHasNoErrors()->assertRedirect($url);
            $this->assertDatabaseCount($table, $count + 1);
            $id = $ids[$table] = DB::table($table)->max('id');
            $this->get("$url/$id")->assertOk();
            $this->get("$url/$id/edit")->assertOk()->assertSee('PUT');
            unset($data['password']);
            $this->put("$url/$id")->assertSessionHasErrors();
            $this->put("$url/$id", $changes[$table] + $data)->assertSessionHasNoErrors()->assertRedirect($url);
            $this->assertDatabaseHas($table, ['id' => $id] + $changes[$table]);
        }
        $user = User::whereEmail('test@sanad.test')->firstOrFail();
        $this->assertSame('sponsor', $user->role);
        $this->assertTrue(Hash::check('example-pass', $user->password));
        foreach (['orphans', 'sponsors', 'sponsorships', 'needs'] as $t) {
            $this->delete("/$t/".$ids[$t])->assertSessionHasErrors('delete');
            $this->assertDatabaseHas($t, ['id' => $ids[$t]]);
        }
        foreach (array_reverse($ids) as $table => $id) {
            $this->delete("/$table/$id")->assertRedirect("/$table");
            $this->assertDatabaseMissing($table, ['id' => $id]);
        }
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_permissions()
    {

        foreach ([null, User::whereRole('sponsor')->firstOrFail()] as $user) {
            if ($user) {
                $this->actingAs($user);
            }
            foreach ($this->tables as $t) {
                foreach ([['get', ''], ['get', '/create'], ['post', ''], ['get', '/1'], ['get', '/1/edit'], ['put', '/1'], ['patch', '/1'], ['delete', '/1']] as [$verb,$path]) {
                    $response = $this->$verb("/$t$path");
                    $user ? $response->assertForbidden() : $response->assertRedirect('/login');
                }
            }
        }
        $this->get('/dashboard')->assertForbidden();
        $this->get('/reports')->assertForbidden();
        Sponsorship::query()->update(['start_date' => '2020-01-01']);
        foreach (['dashboard', 'needs', 'aids', 'sponsorships', 'orphans', 'orphans/1'] as $page) {
            $this->get('/sponsor/'.$page)->assertOk()->assertDontSee(Orphan::first()->full_name)->assertDontSee(Orphan::first()->guardian_phone)->assertDontSee(Need::first()->description)->assertDontSee(Aid::first()->notes);
        }
        $other = User::factory()->create(['role' => 'sponsor']);
        $other->sponsor()->create(['status' => 'active', 'phone' => '12345678']);
        $this->flushSession();
        $this->actingAs($other)->get('/sponsor/orphans/1')->assertNotFound();
        foreach (['orphans', 'needs', 'sponsorships', 'aids'] as $page) {
            $this->get('/sponsor/'.$page)->assertDontSee('OR-1');
        }
        $this->flushSession();
        $this->actingAs($user->fresh());
        $user->sponsor()->update(['status' => 'inactive']);
        $this->get('/sponsor/dashboard')->assertForbidden();
        $this->flushSession();
        $this->actingAs(User::whereRole('admin')->first())->get('/sponsor/dashboard')->assertForbidden();
    }

    public function test_login_and_logout()
    {
        $this->get('/login')->assertOk();
        foreach (User::all() as $user) {
            $user->update(['password' => 'example-pass']);
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors();
            $this->post('/login', ['email' => $user->email, 'password' => 'example-pass'])->assertRedirect($user->role === 'admin' ? '/dashboard' : '/sponsor/dashboard');
            $this->assertAuthenticatedAs($user);
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_only_current_contracts_grant_access()
    {
        $contract = Sponsorship::firstOrFail();
        $contract->update(['start_date' => today()->toDateString()]);
        $this->actingAs($contract->sponsor->user);
        $this->get('/sponsor/aids')->assertOk()->assertSee('OR-1');
        $other = User::factory()->create(['role' => 'sponsor']);
        $profile = $other->sponsor()->create(['status' => 'active', 'phone' => '12345678']);
        $second = $profile->sponsorships()->create([
            'orphan_id' => 1, 'start_date' => today()->toDateString(), 'status' => 'active', 'type' => 'monthly', 'amount' => 10,
        ]);
        $this->flushSession();
        $this->actingAs($other);
        $this->get('/sponsor/needs')->assertOk()->assertSee('OR-1');
        $this->get('/sponsor/aids')->assertOk()->assertDontSee('OR-1');
        $second->update(['status' => 'paused']);
        $this->get('/sponsor/orphans/1')->assertNotFound();
        $second->update(['status' => 'active', 'start_date' => today()->addDay()->toDateString()]);
        $this->get('/sponsor/orphans/1')->assertNotFound();
        $second->update(['start_date' => '2020-01-01', 'end_date' => '2021-01-01']);
        $this->get('/sponsor/orphans/1')->assertNotFound();
    }

    public function test_filters_and_invalid_links()
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $this->get('/reports?report_type=needs&report_status=active')->assertOk()->assertSee('تقرير الاحتياجات')->assertDontSee('تقرير الكفلاء');
        $this->get('/reports?from_date=2025-02-01&to_date=2024-01-01')->assertSessionHasErrors('to_date');
        $contract = Sponsorship::firstOrFail()->toArray();
        $this->put('/sponsorships/1', ['orphan_id' => 2] + $contract)->assertSessionHasErrors('orphan_id');
        $this->post('/sponsorships', ['end_date' => '2020-01-01', 'amount' => -1] + $contract)->assertSessionHasErrors(['end_date', 'amount']);
        $this->put('/needs/2', ['orphan_id' => 1] + Need::findOrFail(2)->toArray())->assertSessionHasErrors('orphan_id');
        $this->post('/sponsors', ['email' => 'admin@sanad.test'])->assertSessionHasErrors('email');
        $this->get('/orphans/999')->assertNotFound();
    }
}
