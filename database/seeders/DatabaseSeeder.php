<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CourseSeeder::class,
            StaffSeeder::class,
            AdminSeeder::class,
            messageSeeder::class,
        ]);
    }
}
