<?php

namespace App\Support;

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class DateHelper
{
    public static function format($date, $format = 'Y/m/d')
    {
        if (!$date) return '-';
        
        $carbonDate = $date instanceof Carbon ? $date : Carbon::parse($date);
        $calendar = config('app.calendar', 'jalali');

        if ($calendar === 'gregorian') {
            return $carbonDate->format($format);
        }

        return Jalalian::fromCarbon($carbonDate)->format($format);
    }

    public static function now($format = 'Y/m/d')
    {
        return self::format(now(), $format);
    }
}