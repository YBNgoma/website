<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarklistController extends Controller
{
    public function show(Classroom $classroom)
    {
        $user = Auth::user();
        abort_unless($classroom->teacher_id === $user->id || $user->role === 'admin', 403);

        $assignments = $classroom->assignments()->orderBy('created_at')->get();
        $students    = $classroom->students()->get();

        $allSubmissions = AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
            ->whereIn('user_id', $students->pluck('id'))
            ->get();

        return view('lms.classroom.marklist', compact('classroom', 'assignments', 'students', 'allSubmissions'));
    }
}
