<?php

namespace App\Filament\DeskWidgets;

use App\Models\GroceryItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Groceries', (string) GroceryItem::query()->count())
                ->description('Basket records')
                ->color('primary'),
        ];
    }
}
