<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'title', 'timeframe'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function items()
    {
        return $this->hasMany(ChecklistItem::class);
    }
}