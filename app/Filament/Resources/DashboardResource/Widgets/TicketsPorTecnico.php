<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\ChartWidget;

class TicketsPorTecnico extends ChartWidget
{
    protected static ?string $heading = 'Tickets reparados por técnico';

    protected function getData(): array
    {
        $tickets = Ticket::where('status', 'reparado')
            ->selectRaw('technician_id, COUNT(*) as total')
            ->groupBy('technician_id')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Tickets reparados',
                    'data' => $tickets->pluck('total'),
                ],
            ],
            'labels' => $tickets->pluck('technician_id'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
