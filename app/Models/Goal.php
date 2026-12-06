<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id', 'title', 'description', 'icon', 'progress', 'target_date', 'status'
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}