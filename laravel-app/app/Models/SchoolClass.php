<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'class_code',
        'description',
        'lead_teacher_id',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'school_class_user', 'school_class_id', 'user_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function leadTeacher()
    {
        return $this->belongsTo(User::class, 'lead_teacher_id');
    }
}
