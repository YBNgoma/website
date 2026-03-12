<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /** Teacher: create form */
    public function create(Classroom $classroom)
    {
        abort_unless($classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin', 403);
        return view('lms.assignment.create', compact('classroom'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        abort_unless($classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin', 403);

        $data = $request->validate([
            'title'        => 'required|string|max:200',
            'instructions' => 'nullable|string',
            'topic'        => 'nullable|string|max:80',
            'points'       => 'nullable|integer|min:0|max:200',
            'due_date'     => 'nullable|date',
        ]);

        // avoid inserting allow_late boolean — let DB default handle it (Neon pooler boolean compat)
        $data['classroom_id'] = $classroom->id;
        $data['created_by']   = Auth::id();

        Assignment::create($data);
        return redirect()->route('lms.classrooms.classwork', $classroom)->with('success', 'Assignment posted!');
    }

    /** Teacher: delete assignment */
    public function destroy(Classroom $classroom, Assignment $assignment)
    {
        abort_unless($classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin', 403);
        $assignment->delete();
        return redirect()->route('lms.classrooms.classwork', $classroom)->with('success', 'Assignment deleted.');
    }

    /** Student: view assignment + submit */
    public function show(Classroom $classroom, Assignment $assignment)
    {
        $this->authorizeAccess($classroom);
        $submission = $assignment->submissionFor(Auth::id());
        $isTeacher  = $classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin';
        return view('lms.assignment.show', compact('classroom', 'assignment', 'submission', 'isTeacher'));
    }

    /** Student: submit or update their submission */
    public function submit(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $data = $request->validate([
            'body'        => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:20480',
        ]);

        $paths = [];
        foreach ($request->file('attachments', []) as $file) {
            $paths[] = $file->store("submissions/".Auth::id()."/{$assignment->id}", 'public');
        }

        AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => Auth::id()],
            [
                'body'         => $data['body'] ?? null,
                'attachments'  => $paths ?: null,
                'status'       => $assignment->isPastDue() ? 'late' : 'turned_in',
                'submitted_at' => now(),
            ]
        );

        return back()->with('success', 'Assignment submitted!');
    }

    /** Student: unsubmit */
    public function unsubmit(Classroom $classroom, Assignment $assignment)
    {
        AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('user_id', Auth::id())
            ->update(['status' => 'assigned', 'submitted_at' => null]);
        return back()->with('success', 'Submission retracted.');
    }

    /** Teacher: grade view — all submissions */
    public function grade(Classroom $classroom, Assignment $assignment)
    {
        abort_unless($classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin', 403);
        $submissions = $assignment->submissions()->with('student')->get();
        $enrolled    = $classroom->students()->get();
        return view('lms.assignment.grade', compact('classroom', 'assignment', 'submissions', 'enrolled'));
    }

    /** Teacher: save grade + feedback */
    public function saveGrade(Request $request, Classroom $classroom, Assignment $assignment, AssignmentSubmission $submission)
    {
        abort_unless($classroom->teacher_id === Auth::id() || Auth::user()->role === 'admin', 403);
        $data = $request->validate([
            'grade'    => 'required|integer|min:0|max:200',
            'feedback' => 'nullable|string',
        ]);
        $submission->update(array_merge($data, ['status' => 'returned']));
        return back()->with('success', 'Grade saved!');
    }

    private function authorizeAccess(Classroom $classroom): void
    {
        $user     = Auth::user();
        $enrolled = $classroom->enrollments()->where('user_id', $user->id)->exists();
        abort_unless($classroom->teacher_id === $user->id || $enrolled, 403);
    }
}
