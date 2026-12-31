<?php

namespace Tests\Feature;

use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class FinalQualityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->artisan('migrate')->assertSuccessful();
        $this->seed();
    }

    public function test_admin_search_and_combined_filters(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $child = Orphan::firstOrFail();
        $name = urlencode($child->full_name);
        $sponsor = urlencode(User::whereRole('sponsor')->firstOrFail()->name);
        foreach ([
            'orphans' => "q=$name&status=active&gender=$child->gender",
            'sponsors' => "q=$sponsor&status=active",
            'sponsorships' => "q=$sponsor&type=monthly",
            'needs' => 'q='.urlencode(Orphan::findOrFail(2)->full_name).'&type=education',
            'aids' => "q=$name&type=cash&from=2026-12-20&to=2026-12-20",
        ] as $table => $params) {
            $this->get("/$table?$params")->assertOk()->assertSee('مسح الفلاتر')
                ->assertViewHas($table, fn ($rows) => $rows->total() > 0);
            $this->get("/$table?q=UnknownRecord")->assertOk()->assertViewHas($table, fn ($rows) => $rows->total() === 0);
        }
        $this->get("/aids?q=$sponsor&type=in_kind")->assertSee('لا توجد نتائج مطابقة');
        $this->get('/aids?from=2026-12-21')->assertViewHas('aids', fn ($rows) => $rows->total() === 1);
        $this->get('/needs?priority=high')->assertViewHas('needs', fn ($rows) => $rows->total() === 1 && $rows->every('priority', 'high'));
        $this->get('/reports?report_type=aids')->assertOk()->assertSee(urldecode($sponsor))->assertSee('دون احتياج مرتبط');
        $this->get('/aids')->assertSee(urldecode($sponsor))->assertSee('دون كفالة مرتبطة');
    }

    public function test_pagination_keeps_validated_filters_only(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $child = Orphan::firstOrFail();
        for ($i = 0; $i < 16; $i++) {
            $copy = $child->replicate();
            $copy->full_name = 'Sample '.$i;
            $copy->save();
        }
        $this->get('/orphans?q=Sample&status=active&extra=ignored')->assertOk()
            ->assertSee('q=Sample&amp;status=active&amp;page=2', false)->assertDontSee('extra=ignored');
        $this->get('/orphans?q=Sample&status=active&page=2')
            ->assertViewHas('orphans', fn ($rows) => $rows->count() === 1);
    }

    public function test_invalid_filters_and_escaped_search(): void
    {
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        foreach (['q[]=a', 'q='.str_repeat('a', 81), 'priority=urgent', 'status[]=active',
            'type=invalid', 'from[]=x&to=2026-01-01', 'from=2026-02-30', 'from=2026-11-01&to=2026-10-01', 'page=-1'] as $params) {
            $this->get('/needs?'.$params)->assertRedirect('/needs')->assertSessionHasErrors('filters');
        }
        $term = '<script>alert(1)</script>';
        $this->get('/orphans?q='.urlencode($term))->assertOk()->assertSee($term)->assertDontSee($term, false);
        $this->get('/aids?q='.urlencode("' OR 1=1 --"))->assertOk()->assertSee('لا توجد نتائج مطابقة');
    }

    public function test_portal_filters_cannot_access_other_children(): void
    {
        Sponsorship::query()->update(['start_date' => '2020-01-01']);
        $this->get('/orphans?q=test')->assertRedirect('/login');
        $this->actingAs(User::whereRole('sponsor')->firstOrFail());
        $this->get('/sponsor/orphans?q=OR-1')->assertOk()->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->assertDontSee(Orphan::first()->full_name);
        $this->get('/sponsor/orphans?q=abc')->assertSessionHasErrors('filters');
        $other = User::factory()->create(['role' => 'sponsor']);
        $other->sponsor()->create(['status' => 'active', 'phone' => '0000000000']);
        $this->flushSession();
        $this->actingAs($other);
        foreach (['orphans', 'sponsorships', 'needs', 'aids'] as $table) {
            $this->get("/$table?q=test")->assertForbidden();
            $this->get("/sponsor/$table?q=1")->assertOk()->assertViewHas('rows', fn ($rows) => $rows->total() === 0);
        }
    }

    public function test_error_pages_hide_exception_details(): void
    {
        foreach ([403, 404, 419, 429, 500] as $code) {
            Route::get('/quality/'.$code, fn () => $code === 500
                ? throw new \RuntimeException('private-marker')
                : abort($code, 'private-marker'));
            foreach ([false, true] as $debug) {
                config(['app.debug' => $debug]);
                $this->get('/quality/'.$code)->assertStatus($code)->assertSee('العودة')
                    ->assertSee('dir="rtl"', false)->assertDontSee('private-marker')->assertDontSee('Stack trace');
                $this->getJson('/quality/'.$code)->assertStatus($code)->assertDontSee('private-marker')->assertJsonMissingPath('trace');
            }
        }
    }
}
