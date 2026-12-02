<?php

namespace App\Filament\DeskWidgets;

use App\Models\AnalyticSnap;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Analytics', (string) AnalyticSnap::query()->count())
                ->description('Simpleanalytics records')
                ->color('primary'),
        ];
    }
}
