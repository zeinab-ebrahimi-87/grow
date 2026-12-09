<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'user_id', 'timeframe', 'review_date', 'answers'];
    protected $casts = ['answers' => 'array', 'review_date' => 'date'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}