<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\PointTransactionFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'answer_id', 'points', 'reason'];

    public function user() { return $this->belongsTo(User::class); }
    public function answer() { return $this->belongsTo(Answer::class); }
}
