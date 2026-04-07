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
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $students = \App\Models\Student::factory(10)->create();
        $courses = \App\Models\Course::factory(5)->create();

        foreach ($students as $student) {
            \App\Models\Enrollment::factory()->create([
                'student_id' => $student->id,
                'course_id' => $courses->random()->id,
            ]);
        }
    }
}
