<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'attendance',
        'gpa',
        'fee_balance',
        'fee_due_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function testScores()
    {
        return $this->hasMany(TestScore::class, 'user_id', 'user_id');
    }

    public function quizSubmissions()
    {
        return $this->hasMany(QuizSubmission::class, 'user_id', 'user_id');
    }
}
