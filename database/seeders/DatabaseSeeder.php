<?php

namespace Database\Seeders;

use App\Models\Parentt;
use Database\Factories\ParentFactory;
use App\Models\Student;
use Database\Factories\StudentFactory;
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
        $this->call(
            [
                StudentExtraSeeder::class
            ]
        );

    // $this->call([StudentSeeder::class]);
        // User::factory(10)->create();
        // Student::factory(10)->create();
        // Parentt::factory(10)->create();
        // Student::factory()->count(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
