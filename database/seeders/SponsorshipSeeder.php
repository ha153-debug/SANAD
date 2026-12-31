<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sponsor;
use App\Models\Orphan;
use App\Models\Sponsorship;
use Illuminate\Database\Seeder;

class SponsorshipSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::where('email', 'sponsor@sanad.test')
            ->firstOrFail();

        $sponsor = Sponsor::where('user_id', $user->id)
            ->firstOrFail();

        $orphan1 = Orphan::where('full_name', 'أحمد محمد')
            ->firstOrFail();

        $orphan2 = Orphan::where('full_name', 'مريم خالد')
            ->firstOrFail();

        Sponsorship::firstOrCreate(
            [
                'sponsor_id' => $sponsor->id,
                'orphan_id' => $orphan1->id,
                'type' => 'monthly',
            ],
            [
                'amount' => 100,
                'start_date' => '2026-12-01',
                'end_date' => null,
                'status' => 'active',
            ]
        );

        Sponsorship::firstOrCreate(
            [
                'sponsor_id' => $sponsor->id,
                'orphan_id' => $orphan2->id,
                'type' => 'one_time',
            ],
            [
                'amount' => 200,
                'start_date' => '2026-12-15',
                'end_date' => null,
                'status' => 'active',
            ]
        );
    }
}
