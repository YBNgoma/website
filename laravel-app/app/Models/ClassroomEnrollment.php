<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomEnrollment extends Model
{
    protected $fillable = ['classroom_id', 'user_id', 'role'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
