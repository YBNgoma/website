<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'classroom_id', 'created_by', 'title', 'instructions',
        'topic', 'points', 'due_date', 'allow_late', 'attachments',
    ];

    protected $casts = [
        'due_date'    => 'datetime',
        'allow_late'  => 'boolean',
        'attachments' => 'array',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function submissionFor(int $userId): ?AssignmentSubmission
    {
        return $this->submissions()->where('user_id', $userId)->first();
    }

    public function isPastDue(): bool
    {
        return $this->due_date && now()->greaterThan($this->due_date);
    }
}
