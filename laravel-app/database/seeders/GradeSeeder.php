<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\User;
use App\Models\Test;
use App\Models\TestScore;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\StudentProfile;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data to prevent integrity violations
        TestScore::query()->delete();
        QuizSubmission::query()->delete();

        // Ensure subjects exist with correct codes from SubjectSeeder
        $maths = Subject::firstOrCreate(['code' => 'MATH'], ['name' => 'Mathematics']);
        $science = Subject::firstOrCreate(['code' => 'COMS'], ['name' => 'Combined Science']);
        $physics = Subject::firstOrCreate(['code' => 'PHYS'], ['name' => 'Physics']);
        
        // Ensure students have profiles
        $students = User::where('role', 'student')->get();
        foreach ($students as $student) {
            StudentProfile::firstOrCreate(
                ['user_id' => $student->id],
                [
                    'attendance' => rand(85, 100),
                    'gpa' => number_format(rand(20, 40) / 10, 1),
                    'fee_balance' => rand(0, 500),
                    'fee_due_date' => now()->addMonths(2),
                ]
            );
        }

        // Create Tests
        $midterm = Test::firstOrCreate(
            ['name' => 'Midterm Exam - Maths', 'subject_id' => $maths->id],
            ['date' => now(), 'total_marks' => 100]
        );

        // Create Quizzes
        $quiz = Quiz::firstOrCreate(
            ['title' => 'Algebra Basics', 'subject_id' => $maths->id],
            [
                'questions' => [
                    ['question' => 'What is 2+2?', 'type' => 'multiple_choice', 'correct_answer' => '4'],
                    ['question' => 'Is 5 > 3?', 'type' => 'true_false', 'correct_answer' => 'true'],
                ]
            ]
        );

        // Seed Scores
        foreach ($students as $student) {
            TestScore::where('test_id', $midterm->id)->where('user_id', $student->id)->delete();
            TestScore::create([
                'test_id' => $midterm->id,
                'user_id' => $student->id,
                'score' => rand(60, 95),
                'grade' => 'B'
            ]);

            QuizSubmission::where('quiz_id', $quiz->id)->where('user_id', $student->id)->delete();
            QuizSubmission::create([
                'quiz_id' => $quiz->id,
                'user_id' => $student->id,
                'answers' => ['0' => '4', '1' => 'true']
            ]);
        }
    }
}
