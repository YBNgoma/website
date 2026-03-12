<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Classroom;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Announcement;
use App\Models\ClassroomEnrollment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class LmsFunctionalTest extends TestCase
{
    use RefreshDatabase;

    public function test_lms_full_workflow()
    {
        Storage::fake('public');

        // 1. Setup Users
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin User']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Teacher User']);
        $student = User::factory()->create(['role' => 'student', 'name' => 'Student User']);

        // 2. Admin Login and Verification
        $response = $this->actingAs($admin)->get('/lms/dashboard');
        $response->assertStatus(200);
        $response->assertSee('My Classrooms');

        // 3. Teacher Workflow
        // Create Classroom
        $response = $this->actingAs($teacher)->post('/lms/classrooms', [
            'name' => 'Physics Form 4',
            'section' => 'A',
            'subject' => 'Physics',
            'room' => 'Lab 1',
            'color' => 'red',
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        
        $classroom = Classroom::first();
        $this->assertNotNull($classroom);
        $this->assertEquals('Physics Form 4', $classroom->name);

        $joinCode = $classroom->join_code;

        // Teacher Post Announcement
        $response = $this->actingAs($teacher)->post('/lms/classrooms/' . $classroom->id . '/announcements', [
            'body' => 'Welcome to Physics class',
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', ['body' => 'Welcome to Physics class']);

        // Teacher Create Assignment
        $response = $this->actingAs($teacher)->post('/lms/classrooms/' . $classroom->id . '/assignments', [
            'title' => 'First Homework',
            'instructions' => 'Solve problems 1 to 5',
            'points' => 100,
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ]);
        $response->assertRedirect();
        
        $assignment = Assignment::first();
        $this->assertNotNull($assignment);
        $this->assertEquals('First Homework', $assignment->title);

        // 4. Student Workflow
        // Join Classroom
        $response = $this->actingAs($student)->post('/lms/classrooms/join', [
            'join_code' => $joinCode,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('classroom_enrollments', [
            'classroom_id' => $classroom->id,
            'user_id' => $student->id,
            'role' => 'student',
        ]);

        // Student Submit Assignment
        $file = UploadedFile::fake()->create('document.pdf', 100);
        
        $response = $this->actingAs($student)->post('/lms/classrooms/' . $classroom->id . '/assignments/' . $assignment->id . '/submit', [
            'body' => 'Here are my answers.',
            'attachments' => [$file],
        ]);
        $response->assertRedirect();
        $submission = AssignmentSubmission::first();
        $this->assertNotNull($submission);

        // 5. Grading Workflow
        $response = $this->actingAs($teacher)->post('/lms/classrooms/' . $classroom->id . '/assignments/' . $assignment->id . '/submissions/' . $submission->id . '/grade', [
            'grade' => 95,
            'feedback' => 'Good job!',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('assignment_submissions', [
            'id' => $submission->id,
            'grade' => 95,
            'feedback' => 'Good job!',
        ]);

        // 6. Marklist
        $response = $this->actingAs($teacher)->get('/lms/classrooms/' . $classroom->id . '/marklist');
        $response->assertStatus(200);
        $response->assertSee('95');

        // 7. Global Features
        $response = $this->actingAs($student)->get('/lms/news');
        $response->assertStatus(200);

        $response = $this->actingAs($student)->get('/lms/calendar');
        $response->assertStatus(200);
        
        // 8. Teacher deletes classroom
        $response = $this->actingAs($teacher)->delete('/lms/classrooms/' . $classroom->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('classrooms', ['id' => $classroom->id]);
    }
}
