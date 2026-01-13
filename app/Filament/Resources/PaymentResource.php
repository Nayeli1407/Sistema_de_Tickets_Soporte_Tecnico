<?php

namespace App\Filament\Resources;

use App\Models\Payment;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\PaymentResource\Pages;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $navigationGroup = 'Pagos';
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Pagos';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Ticket oculto, se toma de la URL
            Forms\Components\Hidden::make('ticket_id')
                ->default(fn() => request()->query('ticket_id'))
                ->required(),

            Forms\Components\Select::make('document_type')
            ->label('Tipo')
                ->options([
                    'cedula' => 'Cédula',
                    'ruc' => 'RUC',
                ])
                ->required(),

            Forms\Components\TextInput::make('document_number')
            ->label('Número Doc')
            ->required(),

            Forms\Components\TextInput::make('card_holder')
            ->label('Nombre Titular')
            ->required(),

            Forms\Components\Select::make('card_type')
                ->options([
                    'visa' => 'Visa',
                    'mastercard' => 'MasterCard',
                ])
                ->label('Tipo Tarjeta')
                ->required(),

            Forms\Components\TextInput::make('last_four_digits')
                ->label('Últimos 4 dígitos')
                ->numeric()
                ->minLength(4)
                ->maxLength(4)
                ->label('Últimos 4 dígitos')
                ->required(),

            // Este campo será asignado automáticamente pero lo puedes mostrar
            Forms\Components\TextInput::make('amount')->numeric()->required() ->label('Monto'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->label('ID'),

            Tables\Columns\TextColumn::make('ticket.id')->label('Ticket'),

            Tables\Columns\TextColumn::make('ticket.report.id')
                ->label('Reporte')
                ->sortable(),

            Tables\Columns\TextColumn::make('ticket.user.name')
                ->label('Cliente'),

            Tables\Columns\TextColumn::make('document_type')
            ->label('Tipo Doc'),
            Tables\Columns\TextColumn::make('document_number')
            ->label('Número Doc'),
            Tables\Columns\TextColumn::make('card_type')
            ->label('Tipo Tarjeta'),
            Tables\Columns\TextColumn::make('last_four_digits')
            ->label('Últimos 4 dígitos'),

            Tables\Columns\TextColumn::make('amount')
            ->money('USD')
            ->label('Monto'),

            Tables\Columns\TextColumn::make('status')
            ->badge()
            ->label('Estado'),
            Tables\Columns\TextColumn::make('created_at')
            ->date()
            ->label('Fecha'),
        ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
        ];
    }
    

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin','usuario']);
    }
}
