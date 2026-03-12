<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Marklist - Victory College</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #1e293b; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #003366; padding-bottom: 20px; margin-bottom: 30px; }
        .school-name { font-size: 28px; font-weight: bold; color: #003366; margin-bottom: 5px; }
        .report-title { font-size: 18px; text-transform: uppercase; letter-spacing: 2px; color: #cc0000; }
        .student-info { margin-bottom: 30px; }
        .info-grid { display: table; width: 100%; }
        .info-item { display: table-cell; width: 50%; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background-color: #f1f5f9; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; font-size: 12px; text-transform: uppercase; color: #64748b; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .bg-success { background-color: #dcfce7; color: #166534; }
        .bg-warning { background-color: #fef9c3; color: #854d0e; }
        .bg-danger { background-color: #fee2e2; color: #991b1b; }
        .section-title { font-size: 16px; font-weight: bold; color: #003366; margin-bottom: 15px; border-left: 4px solid #cc0000; padding-left: 10px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">Victory College</div>
        <div class="report-title">Official Academic Marklist</div>
    </div>

    <div class="student-info">
        <div class="info-grid">
            <div class="info-item">
                <strong>Student:</strong> {{ $user->name }}<br>
                <strong>Email:</strong> {{ $user->email }}
            </div>
            <div class="info-item" style="text-align: right;">
                <strong>Date Generated:</strong> {{ now()->format('M d, Y') }}<br>
                <strong>GPA:</strong> {{ $student->gpa }}
            </div>
        </div>
    </div>

    <div class="section-title">Test Scores</div>
    <table>
        <thead>
            <tr>
                <th>Test Name</th>
                <th>Subject</th>
                <th>Score</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testScores as $score)
            <tr>
                <td>{{ $score->test->name }}</td>
                <td>{{ $score->test->subject->name }}</td>
                <td>{{ $score->score }}</td>
                <td><span class="badge @if($score->grade == 'A') bg-success @elseif($score->grade == 'B') bg-warning @else bg-danger @endif">{{ $score->grade }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Quiz Submissions</div>
    <table>
        <thead>
            <tr>
                <th>Quiz Title</th>
                <th>Subject</th>
                <th>Score</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quizSubmissions as $submission)
            <tr>
                <td>{{ $submission->quiz->title }}</td>
                <td>{{ $submission->quiz->subject->name }}</td>
                <td>{{ $submission->score }}%</td>
                <td>
                    <span class="badge @if($submission->score >= 80) bg-success @elseif($submission->score >= 50) bg-warning @else bg-danger @endif">
                        {{ $submission->score >= 50 ? 'Passed' : 'Failed' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Victory College - An Oasis of Innovation & Excellence | 123 Excellence Blvd, Harare, Zimbabwe
    </div>
</body>
</html>
