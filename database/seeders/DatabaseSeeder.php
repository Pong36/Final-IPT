<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // Create instructors
    \App\Models\Instructor::factory(5)->create()->each(function ($instructor) {
        // Each instructor gets 2 workshops
        \App\Models\Workshop::factory(2)->create([
            'instructor_id' => $instructor->id,
        ])->each(function ($workshop) {
            // Each workshop gets 5 registrations
            \App\Models\Registration::factory(5)->create([
                'workshop_id' => $workshop->id,
            ]);
        });
    });
}

}
