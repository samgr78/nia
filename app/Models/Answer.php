<?php

namespace App\Models;

use App\Enums\AnswerStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    /** @use HasFactory<\Database\Factories\AnswerFactory> */
    use HasFactory;

    protected $fillable = ['prompt_id', 'user_id', 'body', 'status', 'validated_at'];

    protected $casts = [
        'status' => AnswerStatus::class,
        'validated_at' => 'datetime',
    ];

    public function prompt() { return $this->belongsTo(Prompt::class); }
    public function user() { return $this->belongsTo(User::class); }
}
