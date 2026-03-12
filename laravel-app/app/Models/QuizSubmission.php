<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizSubmission extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'score',
        'answers',
    ];

    protected $casts = [
        'answers' => 'json',
    ];

    protected static function booted()
    {
        static::saving(function ($submission) {
            if ($submission->quiz && $submission->answers) {
                $questions = $submission->quiz->questions;
                $correctCount = 0;
                $totalQuestions = count($questions);

                foreach ($questions as $index => $question) {
                    $studentAnswer = $submission->answers[$index] ?? null;
                    if ($studentAnswer !== null && trim(strtolower($studentAnswer)) === trim(strtolower($question['correct_answer']))) {
                        $correctCount++;
                    }
                }

                $submission->score = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;
            }
        });
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
