<?php

namespace Database\Seeders;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsorship;
use Illuminate\Database\Seeder;

class AidSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $orphan1 = Orphan::where('full_name', 'أحمد محمد')
            ->firstOrFail();

        $orphan2 = Orphan::where('full_name', 'مريم خالد')
            ->firstOrFail();

        $sponsorship = Sponsorship::where('orphan_id', $orphan1->id)
            ->where('type', 'monthly')
            ->firstOrFail();

        $need = Need::where('orphan_id', $orphan2->id)
            ->where('type', 'education')
            ->firstOrFail();

        Aid::firstOrCreate(
            [
                'orphan_id' => $orphan1->id,
                'sponsorship_id' => $sponsorship->id,
                'need_id' => null,
                'aid_date' => '2026-12-20',
                'type' => 'cash',
            ],
            [
                'value' => 100,
                'notes' => 'دفعة الكفالة الشهرية',
            ]
        );

        Aid::firstOrCreate(
            [
                'orphan_id' => $orphan2->id,
                'sponsorship_id' => null,
                'need_id' => $need->id,
                'aid_date' => '2026-12-21',
                'type' => 'in_kind',
            ],
            [
                'value' => null,
                'notes' => 'توفير حقيبة ومستلزمات مدرسية',
            ]
        );
    }
}
