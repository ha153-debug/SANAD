<?php

namespace Database\Seeders;

use App\Models\Orphan;
use Illuminate\Database\Seeder;

class OrphanSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        Orphan::firstOrCreate(
            ['full_name' => 'أحمد محمد'],
            [
                'birth_date' => '2018-05-10',
                'gender' => 'male',
                'guardian_name' => 'محمد محمود',
                'guardian_phone' => '0000000001',
                'area' => 'خان يونس',
                'status' => 'active',
            ]
        );

        Orphan::firstOrCreate(
            ['full_name' => 'مريم خالد'],
            [
                'birth_date' => '2020-03-15',
                'gender' => 'female',
                'guardian_name' => 'خالد علي',
                'guardian_phone' => '0000000002',
                'area' => 'دير البلح',
                'status' => 'active',
            ]
        );
    }
}
