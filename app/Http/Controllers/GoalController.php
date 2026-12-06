<?php

namespace App\Http\Controllers;

class GoalController extends Controller
{
    public function index()
    {
        return view('goals.index');
    }
}