<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Goal;
use App\Models\Habit;
use App\Models\Workspace;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('کل کاربران', User::count())
                ->description('تعداد کاربران ثبت‌نام شده')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
                
            Stat::make('فضاهای کاری', Workspace::count())
                ->description('Workspaceهای فعال')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('success'),
                
            Stat::make('اهداف ثبت شده', Goal::count())
                ->description('تعداد کل اهداف کاربران')
                ->descriptionIcon('heroicon-m-flag')
                ->color('warning'),
                
            Stat::make('عادت‌های ساخته شده', Habit::count())
                ->description('تعداد کل عادت‌ها')
                ->descriptionIcon('heroicon-m-heart')
                ->color('danger'),
        ];
    }
}