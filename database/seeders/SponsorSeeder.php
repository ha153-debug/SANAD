<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sponsor;
use Illuminate\Database\Seeder;

class SponsorSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::where('email', 'sponsor@sanad.test')
            ->firstOrFail();
        Sponsor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => '0000000000',
                'status' => 'active',
            ]
        );
    }
}
