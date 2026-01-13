<?php

namespace App\Filament\Resources;

use App\Models\Report;
use App\Models\Product;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\ReportResource\Pages;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\ReportResource\RelationManagers\ProductsRelationManager;


class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Soporte Técnico';
    protected static ?string $navigationLabel = 'Reporte';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'tecnico']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Select::make('ticket_id')
                ->label('Ticket asignado')
                ->options(
                    \App\Models\Ticket::query()
                        ->where('technician_id', auth()->user()->id)
                        ->where('status', '!=', 'reparado')
                        ->with('form')
                        ->get()
                        ->mapWithKeys(fn($ticket) => [
                            $ticket->id => "#{$ticket->id} - {$ticket->form->title}",
                        ])
                )
                ->searchable()
                ->required(),

            Textarea::make('description')
                ->label('Trabajo realizado')
                ->required()
                ->columnSpanFull(),

            Textarea::make('waiting_reason')
                ->label('Motivo de espera (si aplica)')
                ->helperText('Ej: falta de repuestos, aprobación del cliente')
                ->columnSpanFull(),

            /*  PRODUCTOS USADOS  */
            Repeater::make('products')
                ->label('Repuestos utilizados')
                ->schema([
                    Select::make('product_id')
                        ->label('Producto')
                        ->options(
                            \App\Models\Product::where('stock', '>', 0)
                                ->pluck('name', 'id')
                        )
                        ->required(),

                    TextInput::make('quantity')
                        ->label('Cantidad')
                        ->numeric()
                        ->minValue(1)
                        ->required(),
                ])
                ->columns(2)
                ->addActionLabel('Agregar repuesto')

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([

            TextColumn::make('ticket.id')
                ->label('Ticket'),

            TextColumn::make('technician.name')
                ->label('Técnico'),

            TextColumn::make('ticket.status')
                ->label('Estado del Ticket')
                ->badge(),

            TextColumn::make('created_at')
                ->label('Fecha reporte')
                ->dateTime('d/m/Y H:i'),
        ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            'create' => Pages\CreateReport::route('/create'),
            'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }

}
