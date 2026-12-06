<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'title', 'description', 'timeframe'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}