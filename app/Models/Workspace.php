<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'type', 'owner_id'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->hasMany(WorkspaceMember::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'workspace_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }
    public function goals()
    {
        return $this->hasMany(Goal::class);
    }
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
    public function habits()
    {
        return $this->hasMany(Habit::class);
    }
    public function checklists()
    {
        return $this->hasMany(Checklist::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function suggestions()
    {
        return $this->hasMany(Suggestion::class);
    }
}