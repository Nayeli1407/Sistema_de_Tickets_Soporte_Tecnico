<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $ticket = \App\Models\Ticket::with('report.products')->find($data['ticket_id']);

        $data['user_id'] = auth()->id();
        $data['amount'] = $ticket->report->total; // Total del ticket
        $data['status'] = 'pagado';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        // Redirige al listado de pagos o tickets
        return url('/dashboard/payments'); // Cambia si quieres otra página
    }
}


