<?php

namespace Database\Seeders;

use App\Models\Orphan;
use App\Models\Need;
use Illuminate\Database\Seeder;

class NeedSeeder extends Seeder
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

        Need::firstOrCreate(
            [
                'orphan_id' => $orphan1->id,
                'type' => 'medical',
            ],
            [
                'description' => 'يحتاج إلى متابعة طبية',
                'priority' => 'high',
                'status' => 'pending',
                'reported_at' => '2026-12-20',
            ]
        );

        Need::firstOrCreate(
            [
                'orphan_id' => $orphan2->id,
                'type' => 'education',
            ],
            [
                'description' => 'توفير مستلزمات مدرسية',
                'priority' => 'medium',
                'status' => 'pending',
                'reported_at' => '2026-12-20',
            ]
        );
    }
}