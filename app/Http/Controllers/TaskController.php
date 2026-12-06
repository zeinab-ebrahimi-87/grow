<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $workspace = auth()->user()->workspaces()->first();
        $timeframe = $request->query('timeframe', 'daily');
        validator(['timeframe' => $timeframe], ['timeframe' => 'required|in:daily,weekly,monthly'])->validate();

        $tasks = $workspace ? $workspace->tasks()->where('timeframe', $timeframe)->latest()->get() : collect();

        return view('tasks.index', compact('tasks', 'timeframe'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'timeframe' => 'required|in:daily,weekly,monthly',
        ]);

        $workspace = auth()->user()->workspaces()->first();

        if ($workspace) {
            $workspace->tasks()->create([
                'title' => $validated['title'],
                'timeframe' => $validated['timeframe'],
                'status' => 'planned',
                'priority' => 'medium',
            ]);
            return redirect()->back()->with('success', 'برنامه با موفقیت اضافه شد!');
        }

        return redirect()->back()->with('error', 'فضای کاری یافت نشد.');
    }
}