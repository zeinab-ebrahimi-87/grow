<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function __construct()
    {
        set_time_limit(120); // افزایش زمان اجرا به ۲ دقیقه
    }
}
