<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = ['workspace_id', 'name', 'unit', 'target', 'icon'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function logs()
    {
        return $this->hasMany(HabitLog::class);
    }

    // متدی برای گرفتن لاگ امروز
    public function todayLog()
    {
        return $this->logs()->where('user_id', auth()->id())->where('logged_date', now()->toDateString())->first();
    }
}