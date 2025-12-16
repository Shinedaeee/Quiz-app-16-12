<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'text',
        'correct_answer'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
