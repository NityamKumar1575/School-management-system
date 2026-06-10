<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Teacher;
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
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $teachers = Teacher::insert([
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'subject' => 'Mathematics', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Brian Lee', 'email' => 'brian@example.com', 'subject' => 'Science', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $students = Student::insert([
            ['name' => 'Maria Gomez', 'email' => 'maria@example.com', 'dob' => '2008-04-16', 'class' => '7A', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Samuel Patel', 'email' => 'samuel@example.com', 'dob' => '2009-08-02', 'class' => '8B', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fatima Khan', 'email' => 'fatima@example.com', 'dob' => '2008-12-10', 'class' => '7A', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $teacherIds = Teacher::pluck('id')->all();

        $courses = Course::insert([
            ['title' => 'Algebra I', 'code' => 'MATH101', 'teacher_id' => $teacherIds[0], 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Biology', 'code' => 'SCI101', 'teacher_id' => $teacherIds[1], 'created_at' => now(), 'updated_at' => now()],
        ]);

        $studentIds = Student::pluck('id')->all();
        $courseIds = Course::pluck('id')->all();

        Enrollment::insert([
            ['student_id' => $studentIds[0], 'course_id' => $courseIds[0], 'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[1], 'course_id' => $courseIds[1], 'created_at' => now(), 'updated_at' => now()],
            ['student_id' => $studentIds[2], 'course_id' => $courseIds[0], 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
