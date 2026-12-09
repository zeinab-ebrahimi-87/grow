<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'title',
        'description', 
        'status',
        'priority',
        'due_date',
        'timeframe',
        'slot',
        'scheduled_date'
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}