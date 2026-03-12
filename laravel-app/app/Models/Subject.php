<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    public function tests()
    {
        return $this->hasMany(Test::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
