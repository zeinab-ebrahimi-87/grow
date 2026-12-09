<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class UsersChart extends ChartWidget
{
    protected ?string $heading = 'کاربران جدید (۷ روز اخیر)';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;
    protected  ?string $maxHeight = '250px';
    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = \Morilog\Jalali\Jalalian::fromCarbon($date)->format('d M');
            $data[] = User::whereDate('created_at', $date->toDateString())->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'کاربران جدید',
                    'data' => $data,
                    'backgroundColor' => '#6366f1',
                    'borderColor' => '#6366f1',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}