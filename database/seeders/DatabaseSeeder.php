<?php
namespace Database\Seeders;
use App\Models\Instructor;
use App\Models\Course;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $teachers = collect(['Dr. Ahmed Ali', 'Dr. Sara Mohammed', 'Dr. Omar Khalid'])->map(fn ($name) => Instructor::firstOrCreate(['name' => $name]));
        $courses = [
            ['CS101', 'Introduction to Programming', 'Learn variables, decisions, loops and functions.'],
            ['CS201', 'Data Structures', 'Explore lists, trees and efficient algorithms.'],
            ['CS202', 'Database Systems', 'Design relational databases and write SQL queries.'],
            ['CS301', 'Computer Networks', 'Study network models, protocols and communication.'],
            ['CS302', 'Operating Systems', 'Understand processes, memory and file systems.'],
            ['SENG301', 'Software Engineering', 'Explore requirements, design and development practices.'],
            ['SENG302', 'Software Testing', 'Practice unit testing and quality assurance.'],
            ['SENG494', 'Web Development', 'Build web applications with Laravel and Blade.'],
            ['CS401', 'Artificial Intelligence', 'Explore search and introductory machine learning.'],
            ['CS402', 'Information Security', 'Learn foundational security principles and risk management.'],
        ];
        foreach ($courses as $i => [$code, $title, $description]) {
            Course::updateOrCreate(['code' => $code], ['title' => $title, 'description' => $description, 'instructor_id' => $teachers[$i % 3]->id]);
        }
    }
}
