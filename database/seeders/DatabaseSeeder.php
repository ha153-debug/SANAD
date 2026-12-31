<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            $this->call([UserSeeder::class, SponsorSeeder::class, OrphanSeeder::class, SponsorshipSeeder::class, NeedSeeder::class, AidSeeder::class]);
        }
    }
}
