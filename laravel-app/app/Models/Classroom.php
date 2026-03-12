<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Classroom extends Model
{
    protected $fillable = [
        'teacher_id', 'name', 'section', 'subject', 'room',
        'join_code', 'color', 'archived',
    ];

    protected $casts = ['archived' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Classroom $classroom) {
            $classroom->join_code = strtoupper(Str::random(7));
        });
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function enrollments()
    {
        return $this->hasMany(ClassroomEnrollment::class);
    }

    public function students()
    {
        return $this->hasManyThrough(User::class, ClassroomEnrollment::class, 'classroom_id', 'id', 'id', 'user_id')
                    ->where('classroom_enrollments.role', 'student');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class)->orderByDesc('created_at');
    }

    public function materials()
    {
        return $this->hasMany(Material::class)->orderByDesc('created_at');
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class)->orderByDesc('created_at');
    }

    /** Combined stream: announcements + assignments, sorted newest first */
    public function streamItems()
    {
        $announcements = $this->announcements()->with('user')->get()
            ->map(fn($a) => ['type' => 'announcement', 'created_at' => $a->created_at, 'data' => $a]);
        $assignments = $this->assignments()->with('createdBy')->get()
            ->map(fn($a) => ['type' => 'assignment', 'created_at' => $a->created_at, 'data' => $a]);

        return $announcements->concat($assignments)->sortByDesc('created_at')->values();
    }

    public function headerColor(): string
    {
        return match($this->color) {
            'grey'  => 'bg-vc-grey',
            'slate' => 'bg-slate-600',
            default => 'bg-vc-red',
        };
    }
}
