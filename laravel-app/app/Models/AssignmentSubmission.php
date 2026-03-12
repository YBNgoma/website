<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id', 'user_id', 'body', 'attachments',
        'status', 'grade', 'feedback', 'submitted_at',
    ];

    protected $casts = [
        'attachments'  => 'array',
        'submitted_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'turned_in' => 'Turned In',
            'returned'  => 'Returned',
            'late'      => 'Late',
            default     => 'Assigned',
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'turned_in' => 'text-green-600 bg-green-50',
            'returned'  => 'text-blue-600 bg-blue-50',
            'late'      => 'text-orange-600 bg-orange-50',
            default     => 'text-vc-grey-soft bg-vc-silver/40',
        };
    }
}
