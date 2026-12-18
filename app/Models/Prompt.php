<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prompt extends Model
{
    /** @use HasFactory<\Database\Factories\PromptFactory> */
    use HasFactory;

    // app/Models/Prompt.php (à l'intérieur de la classe)
    protected $fillable = ['user_id', 'original_text', 'normalized_text'];

    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(Answer::class); }
}
