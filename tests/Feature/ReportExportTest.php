<?php

namespace Tests\Feature;

use App\Models\Aid;
use App\Models\Orphan;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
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

    /** Reads the parts of a workbook without the zip extension. */
    private function parts(string $zip): array
    {
        $parts = [];
        for ($at = 0; substr($zip, $at, 4) === "PK\x03\x04"; $at += 30 + $h['name'] + $h['extra'] + $h['packed']) {
            $h = unpack('vversion/vflags/vmethod/vtime/vdate/Vcrc/Vpacked/Vsize/vname/vextra', substr($zip, $at + 4, 26));
            $data = substr($zip, $at + 30 + $h['name'] + $h['extra'], $h['packed']);
            $data = $h['method'] === 8 ? gzinflate($data) : $data;
            $this->assertSame($h['crc'], crc32($data));
            $this->assertNotFalse(simplexml_load_string($data));
            $parts[substr($zip, $at + 30, $h['name'])] = $data;
        }

        return $parts;
    }

    public function test_totals_cover_every_matching_record(): void
    {
        $child = Orphan::first();
        Aid::query()->delete();
        for ($i = 0; $i < 20; $i++) {
            Aid::create(['orphan_id' => $child->id, 'type' => 'cash', 'value' => 10.5, 'aid_date' => '2026-01-01']);
        }
        $monthly = number_format((float) Sponsorship::where('type', 'monthly')->sum('amount'), 2);
        $this->admin()->get('/reports?report_type=aids')->assertOk()->assertSee('210.00')->assertSee('صفحة 1 من 2');
        $this->get('/reports/print?report_type=aids')->assertOk()->assertSee('210.00')->assertSee('(20)');
        $this->get('/reports?report_type=sponsorships')->assertSee('مجموع المبالغ الشهرية')->assertSee($monthly);
    }

    public function test_excel_file_follows_the_filters_and_keeps_text_as_text(): void
    {
        Orphan::first()->update(['full_name' => '=1+1 <b>&"', 'area' => "سطر\x07"]);
        $response = $this->admin()->get('/reports/export')->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringContainsString('.xlsx', $response->headers->get('Content-Disposition'));
        $parts = $this->parts($response->getContent());
        $this->assertSame(5, substr_count($parts['xl/workbook.xml'], '<sheet '));
        $orphans = $parts['xl/worksheets/sheet1.xml'];
        $this->assertStringContainsString('=1+1 &lt;b&gt;&amp;&quot;', $orphans);
        $this->assertStringNotContainsString('<f>', $orphans);
        $this->assertSame(Orphan::count() + 1, substr_count($orphans, '<row '));

        $parts = $this->parts($this->get('/reports/export?report_type=sponsorships&report_status=completed')->assertOk()->getContent());
        $this->assertSame(1, substr_count($parts['xl/workbook.xml'], '<sheet '));
        $this->assertStringContainsString('الكفالات', $parts['xl/workbook.xml']);
        $this->assertSame(3, substr_count($parts['xl/worksheets/sheet1.xml'], '<row '), 'heading and two totals');
    }

    public function test_print_page_escapes_and_lists_filters(): void
    {
        Orphan::first()->update(['full_name' => '<script>x</script>']);
        $this->admin()->get('/reports/print?report_type=orphans&report_status=active&from_date=2020-01-01')->assertOk()
            ->assertDontSee('<script>x', false)->assertSee('نشط أو مفتوح')->assertSee('2020-01-01')->assertDontSee('الكفلاء (');
        $this->get('/reports/print?report_type=bad')->assertSessionHasErrors('report_type');
        $this->get('/reports/export?from_date=2026-02-01&to_date=2026-01-01')->assertSessionHasErrors('to_date');
    }

    public function test_guests_and_sponsors_cannot_export(): void
    {
        $this->get('/reports/export')->assertRedirect('/login');
        $this->get('/reports/print')->assertRedirect('/login');
        $this->actingAs(User::where('role', 'sponsor')->first());
        $this->get('/reports/export')->assertForbidden();
        $this->get('/reports/print')->assertForbidden();
    }
}
