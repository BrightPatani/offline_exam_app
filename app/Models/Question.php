<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'exam_id',
        'text',
        'options',
        'correct_option',
        'diagram',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_option' => 'integer',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function getCorrectAnswer(): string
    {
        return $this->options[$this->correct_option] ?? '';
    }
}
