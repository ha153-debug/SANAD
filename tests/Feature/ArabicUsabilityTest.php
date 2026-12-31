<?php

namespace Tests\Feature;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use App\Support\Arabic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArabicUsabilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): static
    {
        return $this->actingAs(User::where('role', 'admin')->first());
    }

    private function orphan(array $changes = []): array
    {
        return $changes + [
            'full_name' => 'يزن الأسطل', 'birth_date' => today()->subYears(8)->toDateString(), 'gender' => 'male',
            'guardian_name' => 'ولي أمر', 'guardian_phone' => '0599000000', 'area' => 'غزة', 'status' => 'active',
        ];
    }

    public function test_search_ignores_interchangeable_arabic_letters(): void
    {
        Orphan::create($this->orphan());
        Orphan::create($this->orphan(['full_name' => 'حسين الاسطل']));

        foreach (['الأسطل', 'الاسطل', 'الإسطل'] as $term) {
            $this->admin()->get('/orphans?q='.urlencode($term))->assertOk()->assertSee('يزن الأسطل')->assertSee('حسين الاسطل');
        }
        $this->get('/orphans?q='.urlencode('غزه'))->assertSee('يزن الأسطل');
        foreach (['sponsors', 'sponsorships', 'needs', 'aids'] as $page) {
            $this->get('/'.$page.'?q='.urlencode('احمد'))->assertOk();
        }
    }

    public function test_search_treats_wildcards_as_text(): void
    {
        foreach (['%', '_', '!'] as $term) {
            $this->admin()->get('/orphans?q='.urlencode($term))->assertOk()->assertSee('لا توجد نتائج مطابقة');
        }
        Orphan::create($this->orphan(['area' => 'حي 50%']));
        $this->get('/orphans?q='.urlencode('50%'))->assertSee('حي 50%');
    }

    public function test_orphan_age_name_and_phone_rules(): void
    {
        $limit = today()->subYears(18);
        $this->admin()->post('/orphans', $this->orphan(['birth_date' => $limit->toDateString()]))->assertSessionHasErrors('birth_date');
        $this->post('/orphans', $this->orphan(['full_name' => '12345']))->assertSessionHasErrors('full_name');
        $this->post('/orphans', $this->orphan(['birth_date' => $limit->copy()->addDay()->toDateString(), 'guardian_phone' => '٠٥٩٩١٢٣٤٥٦']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orphans', ['guardian_phone' => '0599123456']);
    }

    public function test_file_of_an_older_orphan_can_still_be_edited(): void
    {
        $data = $this->orphan(['birth_date' => today()->subYears(20)->toDateString()]);
        $orphan = Orphan::create($data);

        $this->admin()->put('/orphans/'.$orphan->id, ['area' => 'رفح'] + $data)->assertSessionHasNoErrors();
        $this->assertSame('رفح', $orphan->fresh()->area);
    }

    public function test_admin_files_show_related_records_and_currency(): void
    {
        $contract = Sponsorship::with('sponsor.user', 'orphan')->first();

        $this->admin()->get('/orphans/'.$contract->orphan_id)->assertOk()
            ->assertSee(route('sponsorships.show', $contract), false)->assertSee($contract->sponsor->user->name)
            ->assertSee(config('sanad.currency'));
        $this->get('/sponsors/'.$contract->sponsor_id)->assertOk()->assertSee($contract->orphan->full_name);
    }

    public function test_sponsor_sees_child_records_without_identifying_text(): void
    {
        $this->travelTo('2026-12-31');
        $user = User::where('role', 'sponsor')->first();
        $contract = $user->sponsor->sponsorships()->active()->firstOrFail();
        $child = $contract->orphan;
        Need::create(['orphan_id' => $child->id, 'type' => 'food', 'description' => 'secret-need', 'priority' => 'high', 'status' => 'open', 'reported_at' => '2026-12-20']);
        Aid::create(['orphan_id' => $child->id, 'sponsorship_id' => $contract->id, 'type' => 'cash', 'value' => 61, 'aid_date' => '2026-12-21', 'notes' => 'secret-note']);
        Aid::create(['orphan_id' => $child->id, 'type' => 'cash', 'value' => 987, 'aid_date' => '2026-12-22']);

        $this->actingAs($user)->get('/sponsor/orphans/'.$child->id)->assertOk()
            ->assertSee('غذائي')->assertSee('61')->assertDontSee('987')
            ->assertDontSee('secret-need')->assertDontSee('secret-note')
            ->assertDontSee($child->full_name)->assertDontSee($child->guardian_name)->assertDontSee($child->guardian_phone);
    }

    public function test_years_follow_arabic_counting(): void
    {
        $this->assertSame(['أقل من سنة', 'سنة واحدة', 'سنتان', '8 سنوات', '10 سنوات', '11 سنة'], array_map([Arabic::class, 'years'], [0, 1, 2, 8, 10, 11]));
    }
}
