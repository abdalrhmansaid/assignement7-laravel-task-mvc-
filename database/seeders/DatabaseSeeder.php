<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters: students reference courses via course_id,
        // so CourseSeeder must run before StudentSeeder.
        $this->call([
            CourseSeeder::class,
            StudentSeeder::class,
        ]);
    }
}
