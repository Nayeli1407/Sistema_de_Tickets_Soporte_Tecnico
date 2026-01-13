<?php

namespace App\Filament\Resources\TicketResource\Pages;

use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\TicketResource;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Información del Ticket')
                    ->schema([
                        TextEntry::make('id')->label('N° Ticket'),
                        TextEntry::make('status')->label('Estado'),
                        TextEntry::make('priority')->label('Prioridad'),
                        TextEntry::make('technician.name')->label('Técnico'),
                        TextEntry::make('created_at')->label('Fecha ingreso')->date(),
                        TextEntry::make('end_date')->label('Fecha finalización')->date(),
                    ])
                    ->columns(2),

                Section::make('Solicitud del Usuario')
                    ->schema([
                        TextEntry::make('form.title')->label('Título'),
                        TextEntry::make('form.description')->label('Descripción'),
                        TextEntry::make('form.category.name')->label('Categoría'),
                    ]),

                Section::make('Reporte del Técnico')
                    ->schema([
                        TextEntry::make('report.description')
                            ->label('Trabajo realizado')
                            ->visible(fn($record) => $record->report !== null),

                        TextEntry::make('report.waiting_reason')
                            ->label('Motivo de espera')
                            ->visible(fn($record) => $record->report !== null),
                    ]),

                Section::make('Repuestos utilizados')
                    ->visible(fn($record) => $record->report && $record->report->products->count())
                    ->schema([
                        RepeatableEntry::make('report.products')
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Repuesto'),

                                TextEntry::make('pivot.quantity')
                                    ->label('Cantidad'),

                                TextEntry::make('pivot.price')
                                    ->label('Precio')
                                    ->money('USD'),

                                TextEntry::make('pivot.subtotal')
                                    ->label('Subtotal')
                                    ->money('USD'),
                            ])
                            ->columns(4),
                    ]),

                Section::make('Pago')
                    ->visible(fn($record) => $record->report)
                    ->schema([
                        TextEntry::make('report.total')
                            ->label('TOTAL A PAGAR')
                            ->money('USD')
                            ->size('lg')
                            ->weight('bold'),
                    ]),


            ]);
    }
}
