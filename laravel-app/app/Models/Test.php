<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'name',
        'subject_id',
        'date',
        'total_marks',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function testScores()
    {
        return $this->hasMany(TestScore::class);
    }
}
