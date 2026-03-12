<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'title',
        'subject_id',
        'questions',
    ];

    protected $casts = [
        'questions' => 'json',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function submissions()
    {
        return $this->hasMany(QuizSubmission::class);
    }
}
