<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function store(Request $request, Classroom $classroom)
    {
        $this->authorizeAccess($classroom);
        $request->validate(['body' => 'required|string|max:2000']);

        Announcement::create([
            'classroom_id' => $classroom->id,
            'user_id'      => Auth::id(),
            'body'         => $request->body,
        ]);

        return back()->with('success', 'Announcement posted!');
    }

    public function destroy(Classroom $classroom, Announcement $announcement)
    {
        $isTeacher = $classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin';
        abort_unless($announcement->user_id === Auth::id() || $isTeacher, 403);
        $announcement->delete();
        return back()->with('success', 'Deleted.');
    }

    private function authorizeAccess(Classroom $classroom): void
    {
        $user     = Auth::user();
        $enrolled = $classroom->enrollments()->where('user_id', $user->id)->exists();
        abort_unless($classroom->teacher_id === $user->id || $enrolled, 403);
    }
}
