<?php

namespace Tests\Feature;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-31 10:00:00');
        $user = User::factory()->create(['name' => 'سامي الكافل']);
        $user->role = 'sponsor';
        $user->save();
        $idle = User::factory()->create(['name' => 'رامي حسان']);
        $idle->role = 'sponsor';
        $idle->save();
        $sponsor = Sponsor::create(['user_id' => $user->id, 'phone' => '0590000000', 'status' => 'active']);
        Sponsor::create(['user_id' => $idle->id, 'phone' => '0590000001', 'status' => 'active']);

        $a = $this->orphan('أحمد الأسطل', 'male', '2018-05-10', 'خان يونس');
        $b = $this->orphan('ليلى عودة', 'female', '2012-01-01', 'مواصي خان يونس');
        $this->orphan('هدى سالم', 'female', '2022-03-03', 'غزة');
        $contract = ['sponsor_id' => $sponsor->id, 'type' => 'monthly', 'status' => 'active', 'start_date' => '2026-01-01'];
        $link = Sponsorship::create($contract + ['orphan_id' => $a->id, 'amount' => 100, 'end_date' => '2027-01-13']);
        Sponsorship::create($contract + ['orphan_id' => $b->id, 'amount' => 50, 'end_date' => '2026-06-01']);
        $need = ['reported_at' => '2026-12-01'];
        $met = Need::create($need + ['orphan_id' => $a->id, 'type' => 'medical', 'description' => 'نظارة', 'priority' => 'high', 'status' => 'open']);
        Need::create($need + ['orphan_id' => $b->id, 'type' => 'food', 'description' => 'طرد غذائي', 'priority' => 'low', 'status' => 'pending']);
        Need::create($need + ['orphan_id' => $b->id, 'type' => 'medical', 'description' => 'دواء', 'priority' => 'high', 'status' => 'completed']);
        Aid::create(['orphan_id' => $a->id, 'sponsorship_id' => $link->id, 'need_id' => $met->id, 'type' => 'cash', 'value' => 60, 'aid_date' => '2026-12-20']);
        Aid::create(['orphan_id' => $b->id, 'type' => 'cash', 'value' => 40, 'aid_date' => '2026-11-05']);
        Aid::create(['orphan_id' => $b->id, 'type' => 'in_kind', 'aid_date' => '2026-12-21']);
    }

    private function orphan(string $name, string $gender, string $birth, string $area): Orphan
    {
        return Orphan::create(['full_name' => $name, 'gender' => $gender, 'birth_date' => $birth, 'area' => $area,
            'guardian_name' => 'سر', 'guardian_phone' => '0591234567', 'status' => 'active']);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    public function test_questions_are_answered_from_the_records(): void
    {
        $this->actingAs($this->admin());
        // question => [text that must appear, labels that must appear in order (null: do not check)]
        $cases = [
            'من الأيتام بلا كفالة سارية؟' => ['بلا كفالة سارية — العدد: 2.', ['ليلى عودة', 'هدى سالم']],
            'مين الايتام اللي ما عندهم كفيل' => ['بلا كفالة سارية — العدد: 2.', ['ليلى عودة', 'هدى سالم']],
            'كفلاء بدون أيتام' => ['بلا كفالة سارية — العدد: 1.', ['رامي حسان']],
            'ما الاحتياجات العاجلة المفتوحة؟' => ['غير مكتملة — العدد: 1.', ['نظارة']],
            'الاحتياجات الطبية' => ['طبي — العدد: 2.', null],
            'احتياجات لم تصلها مساعدة' => ['لم تُسجَّل لها مساعدة — العدد: 1.', ['طرد غذائي']],
            'أي كفالات تنتهي خلال شهر؟' => ['خلال 30 يومًا — العدد: 1.', ['أحمد الأسطل']],
            'كفالات تنتهي هذا الشهر' => ['حتى نهاية هذا الشهر — العدد: 0.', []],
            'الكفالات المنتهية' => ['المنتهية — العدد: 1.', ['ليلى عودة']],
            'كم كفالة سارية' => ['السارية — العدد: 1.', null],
            'كم مجموع المساعدات هذا الشهر؟' => ['هذا الشهر: 60.00', []],
            'مجموع المساعدات النقدية' => ['نقدية: 100.00', []],
            'كم مجموع المساعدات الشهر الماضي' => ['الشهر الماضي: 40.00', []],
            'مجموع الكفالات الشهرية' => ['السارية: 100.00', []],
            'أحدث المساعدات' => ['المساعدات — العدد: 3.', ['2026-12-21', '2026-12-20', '2026-11-05']],
            'أيتام أصغر من ١٠ سنوات' => ['أصغر من 10 — العدد: 2.', ['أحمد الأسطل', 'هدى سالم']],
            'أيتام أكبر من 8 سنوات' => ['أكبر من 8 — العدد: 1.', ['ليلى عودة']],
            'كم يتيم في خان يونس؟' => ['منطقة خان يونس — العدد: 2.', ['أحمد الأسطل', 'ليلى عودة']],
            'كم عدد البنات الأيتام' => ['إناث — العدد: 2.', null],
            'كم يتيم مكفول' => ['لهم كفالة سارية — العدد: 1.', ['أحمد الأسطل']],
            'احتياجات احمد الاسطل' => ['المطابقة للاسم: 1.', ['أحمد الأسطل']],
            'ليلى' => ['المطابقة للاسم: 1.', ['ليلى عودة']],
            'سامي' => ['المطابقة للاسم: 1.', ['سامي الكافل']],
        ];
        foreach ($cases as $question => [$text, $labels]) {
            $this->travel(3)->seconds();
            $answer = $this->postJson('/assistant', ['question' => $question])->assertOk()->json();
            $this->assertStringContainsString($text, $answer['text'], $question);
            if ($labels !== null) {
                $this->assertCount(count($labels), $answer['items'], $question);
                foreach ($labels as $index => $label) {
                    $this->assertStringContainsString($label, $answer['items'][$index]['label'], $question);
                    $this->get($answer['items'][$index]['url'])->assertOk();
                }
            }
            $this->assertStringNotContainsString('0591234567', json_encode($answer));
        }
    }

    public function test_unknown_questions_offer_suggestions_that_all_work(): void
    {
        $this->actingAs($this->admin());
        $answer = $this->postJson('/assistant', ['question' => 'ما عاصمة فرنسا؟'])->assertOk()->json();
        $this->assertStringContainsString('لم أفهم السؤال', $answer['text']);
        $this->assertNotEmpty($answer['suggestions']);
        foreach ($answer['suggestions'] as $question) {
            $this->postJson('/assistant', compact('question'))->assertOk()->assertJsonPath('suggestions', []);
        }
    }

    public function test_input_is_validated_limited_and_escaped(): void
    {
        $this->actingAs($this->admin());
        $this->postJson('/assistant', [])->assertStatus(422);
        $this->postJson('/assistant', ['question' => str_repeat('ا', 201)])->assertStatus(422);
        $this->postJson('/assistant', ['question' => "'; DROP TABLE orphans; -- %_!"])->assertOk();
        $this->assertSame(3, Orphan::count());
        $this->post('/assistant', ['question' => '<b>x</b>'])->assertOk()->assertDontSee('<b>x</b>', false)->assertSee('لم أفهم السؤال');
        for ($i = 0; $i < 30; $i++) {
            $last = $this->postJson('/assistant', ['question' => 'ليلى']);
        }
        $last->assertStatus(429);
    }

    public function test_only_the_administrator_can_use_it(): void
    {
        $this->get('/assistant')->assertRedirect('/login');
        $this->postJson('/assistant', ['question' => 'الأيتام'])->assertUnauthorized();
        $this->actingAs(User::where('role', 'sponsor')->first());
        $this->get('/assistant')->assertForbidden();
        $this->postJson('/assistant', ['question' => 'الأيتام'])->assertForbidden();
    }

    public function test_page_is_linked_for_the_administrator(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertOk()->assertSee(url('assistant'), false);
        $this->get('/assistant')->assertOk()->assertSee('المساعد الذكي')->assertSee('name="question"', false);
    }
}
