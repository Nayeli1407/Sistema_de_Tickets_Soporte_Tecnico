<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Ticket;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Support\Enums\IconSize;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\TicketResource\Pages;


class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationLabel = 'Seguimiento de Ticket';
    protected static ?string $navigationGroup = 'Ticket';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                //
                Select::make('technician_id')
                    ->label('Técnico asignado')
                    ->visible(fn() => auth()->user()?->hasRole('super_admin'))
                    ->relationship('technician', 'name')
                    ->searchable()
                    ->preload(),

                Select::make('status')
                    ->label('Estado del ticket')
                    ->options([
                        'ingresado' => 'Ingresado',
                        'en_reparacion' => 'En reparación',
                        'reparado' => 'Reparado',
                    ])
                    ->visible(fn() => auth()->user()?->hasRole('tecnico'))
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('form.title')
                    ->label('Título')
                    ->searchable(),

                TextColumn::make('form.description')
                    ->label('Descripción')
                    ->limit(30),

                TextColumn::make('priority')
                    ->label('Prioridad')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'baja' => 'success',
                        'media' => 'warning',
                        'alta' => 'danger',
                    }),

                TextColumn::make('form.category.name')
                    ->label('Categoría'),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'ingresado' => 'info',
                        'en_reparacion' => 'warning',
                        'reparado' => 'success',
                    }),

                TextColumn::make('technician.name')
                    ->label('Técnico')
                    ->placeholder('Sin asignar'),

                Tables\Columns\TextColumn::make('payment.amount')
                    ->label('Total Pagado')
                    ->money('USD'),

                Tables\Columns\TextColumn::make('payment.status')
                    ->label('Estado del Pago')
                    ->badge(),

            ])

            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('ticket_pdf')
                    ->label('Ticket')
                    ->icon('heroicon-o-document')
                    ->color('primary')
                    ->button()
                    ->visible(function ($record) {
                        $user = Auth()->user();

                        return
                            !is_null($record->technician_id)
                            &&
                            (
                                $user->hasRole('super_admin')
                                || $record->user_id === $user->id
                            );
                    })
                    ->url(fn($record) => route('pdf.ticket', $record->id))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('messages')
                    ->label('Mensajes')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('info')
                    ->iconSize(IconSize::Medium)
                    ->button()
                    ->url(fn($record) => static::getUrl('messages', ['record' => $record])),

                Tables\Actions\ViewAction::make()
                    ->label('Ver Reporte')
                    ->icon('heroicon-o-eye')
                    ->button()
                    ->visible(
                        fn($record) =>
                        // El botón solo aparece cuando hay reporte
                        $record->report !== null
                    ),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('pay')
                    ->label('Pagar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->visible(
                        fn($record) =>
                        $record->status === 'reparado' &&
                            $record->payment === null
                    )
                    ->url(
                        fn($record) =>
                        // Genera URL con ticket_id como query string
                        \App\Filament\Resources\PaymentResource::getUrl('create') . '?ticket_id=' . $record->id
                    ),

            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),

            'messages' => Pages\TicketMessages::route('/{record}/messages'),
            'view' => Pages\ViewTicket::route('/{record}/view'),

        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::check();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('usuario');
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return parent::getEloquentQuery();
        }

        if ($user->hasRole('tecnico')) {
            return parent::getEloquentQuery()
                ->where('technician_id', $user->id);
        }

        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'tecnico']);
    }
}
