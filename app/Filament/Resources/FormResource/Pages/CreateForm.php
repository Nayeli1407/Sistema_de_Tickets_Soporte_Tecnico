<?php

namespace App\Filament\Resources\FormResource\Pages;

use App\Filament\Resources\FormResource;
use App\Models\Ticket;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateForm extends CreateRecord
{
    protected static string $resource = FormResource::class;

    protected function afterCreate(): void
    {
        Ticket::create([
            'form_id' => $this->record->id,
            'user_id' => Auth::id(),
            'priority' => $this->record->priority,
            'status' => 'ingresado',
        ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }
}
