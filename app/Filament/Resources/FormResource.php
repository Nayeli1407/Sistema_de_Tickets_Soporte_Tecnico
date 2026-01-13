<?php

namespace App\Filament\Resources;

use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\Form as FormModel;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\FormResource\Pages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class FormResource extends Resource
{
    protected static ?string $model = FormModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-plus';
    protected static ?string $navigationLabel = 'Crear Solicitud';
    protected static ?string $navigationGroup = 'Ticket';
    protected static ?int $navigationSort = 3;
    
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'usuario']);
    }
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                TextInput::make('description')
                    ->label('Descripción')
                    ->required()
                    ->columnSpanFull(),

                Select::make('priority')
                    ->label('Prioridad')
                    ->options([
                        'baja' => 'Baja',
                        'media' => 'Media',
                        'alta' => 'Alta',
                    ])
                    ->required(),

                FileUpload::make('image')
                    ->label('Imagen')
                    ->image()
                    ->directory('forms')
                    ->nullable(),

                Select::make('category_id')
                    ->label('Categoria')
                    ->relationship('category', 'name')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Descripción'),

                TextColumn::make('priority')
                    ->label('Prioridad')
                    ->colors([
                        'success' => 'baja',
                        'warning' => 'media',
                        'danger'  => 'alta',
                    ]),

                TextColumn::make('category.name')
                    ->label('Categoría'),

                ImageColumn::make('image')
                    ->label('Imagen')
                    ->circular(),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->since(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListForms::route('/'),
            'create' => Pages\CreateForm::route('/create'),
            'edit' => Pages\EditForm::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return "Solicitud";
    }

    //Con esto oculto cosas del menú a usarios
    public static function canViewAny(): bool
    {
        return Auth::check();
    }
    
     public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        return parent::getEloquentQuery();
    }

}
