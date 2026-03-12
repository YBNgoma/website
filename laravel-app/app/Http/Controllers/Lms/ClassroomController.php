<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assignment;
use App\Models\Announcement;
use App\Models\ClassroomEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    /** Dashboard: list all classrooms for the logged-in user */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'teacher' || $user->role === 'admin') {
            $classrooms = Classroom::where('teacher_id', $user->id)
                ->whereRaw('archived = false')->get();
            return view('lms.dashboard', compact('classrooms'));
        }

        // Student
        $classrooms = Classroom::whereHas('enrollments', fn($q) => $q->where('user_id', $user->id))
            ->whereRaw('archived = false')->get();
        return view('lms.dashboard', compact('classrooms'));
    }

    /** Create classroom (teacher only) */
    public function create()
    {
        $this->authorizeTeacher();
        return view('lms.classroom.create');
    }

    public function store(Request $request)
    {
        $this->authorizeTeacher();
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'section' => 'nullable|string|max:80',
            'subject' => 'nullable|string|max:80',
            'room'    => 'nullable|string|max:80',
            'color'   => 'nullable|in:red,grey,slate',
        ]);
        $data['teacher_id'] = Auth::id();
        $classroom = Classroom::create($data);
        return redirect()->route('lms.classrooms.stream', $classroom);
    }

    /** Join classroom by code (student) */
    public function join(Request $request)
    {
        $code = strtoupper(trim($request->join_code));
        $classroom = Classroom::where('join_code', $code)->firstOrFail();

        if ($classroom->teacher_id === Auth::id()) {
            return back()->withErrors(['join_code' => 'You are the teacher of this class.']);
        }

        ClassroomEnrollment::firstOrCreate([
            'classroom_id' => $classroom->id,
            'user_id'      => Auth::id(),
        ], ['role' => 'student']);

        return redirect()->route('lms.classrooms.stream', $classroom);
    }

    /** Stream: announcements + assignments */
    public function stream(Classroom $classroom)
    {
        $this->authorizeAccess($classroom);
        $stream = $classroom->streamItems();
        $isTeacher = $this->isTeacher($classroom);
        return view('lms.classroom.stream', compact('classroom', 'stream', 'isTeacher'));
    }

    /** Classwork tab: assignments grouped by topic */
    public function classwork(Classroom $classroom)
    {
        $this->authorizeAccess($classroom);
        $assignments = $classroom->assignments()->with('submissions')->get()
            ->groupBy(fn($a) => $a->topic ?: 'No Topic');
        try {
            $materials = $classroom->materials()->get()->groupBy(fn($m) => $m->topic ?: 'No Topic');
        } catch (\Exception $e) {
            $materials = collect();
        }
        $isTeacher = $this->isTeacher($classroom);
        return view('lms.classroom.classwork', compact('classroom', 'assignments', 'materials', 'isTeacher'));
    }

    /** Members tab */
    public function members(Classroom $classroom)
    {
        $this->authorizeAccess($classroom);
        $enrollments = $classroom->enrollments()->with('user')->get();
        $isTeacher = $this->isTeacher($classroom);
        return view('lms.classroom.members', compact('classroom', 'enrollments', 'isTeacher'));
    }

    // ── Helpers ────────────────────────────────────────────

    /** Delete classroom (teacher who owns it or admin) */
    public function destroy(Classroom $classroom)
    {
        $user = Auth::user();
        abort_unless($classroom->teacher_id === $user->id || $user->role === 'admin', 403);
        $classroom->delete();
        return redirect()->route('lms.dashboard')->with('success', 'Classroom deleted.');
    }

    /** Remove a student from the class (teacher/admin only) */
    public function removeMember(Classroom $classroom, ClassroomEnrollment $enrollment)
    {
        $user = Auth::user();
        abort_unless($classroom->teacher_id === $user->id || $user->role === 'admin', 403);
        $enrollment->delete();
        return back()->with('success', 'Student removed from class.');
    }

    private function authorizeTeacher(): void
    {
        $role = Auth::user()->role ?? '';
        abort_unless(in_array($role, ['teacher', 'admin']), 403);
    }

    private function isTeacher(Classroom $classroom): bool
    {
        return $classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin';
    }

    private function authorizeAccess(Classroom $classroom): void
    {
        $user = Auth::user();
        $enrolled = $classroom->enrollments()->where('user_id', $user->id)->exists();
        abort_unless($classroom->teacher_id === $user->id || $enrolled, 403);
    }
}
