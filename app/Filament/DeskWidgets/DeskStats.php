<?php

namespace App\Filament\DeskWidgets;

use App\Models\RankedTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Rank', (string) RankedTask::query()->count())
                ->description('Rankdesk records')
                ->color('primary'),
        ];
    }
}
