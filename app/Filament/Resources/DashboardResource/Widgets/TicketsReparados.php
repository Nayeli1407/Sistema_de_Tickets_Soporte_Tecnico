<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketsReparados extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Tickets Reparados',
                Ticket::where('status', 'reparado')->count()
            )
            ->description('Tickets finalizados correctamente')
            ->icon('heroicon-o-check-circle')
            ->color('success'),
        ];
    }
}
