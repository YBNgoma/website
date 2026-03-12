<?php

namespace App\Http\Controllers;

use App\Models\StudentProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    public function download(StudentProfile $record)
    {
        $record->load(['user', 'testScores.test.subject', 'quizSubmissions.quiz.subject']);

        $pdf = Pdf::loadView('reports.student-marklist', [
            'student' => $record,
            'user' => $record->user,
            'testScores' => $record->testScores,
            'quizSubmissions' => $record->quizSubmissions,
        ]);

        return $pdf->download("Marklist_{$record->user->name}.pdf");
    }
}
