<?php

namespace App\Filament\Resources\TicketResource\Pages;

use Filament\Resources\Pages\Page;
use App\Filament\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;

class TicketMessages extends Page
{
    protected static string $resource = TicketResource::class;

    protected static string $view =
        'filament.resources.ticket-resource.pages.ticket-messages';

    public Ticket $ticket;

    // Recibe el ID del ticket
    public function mount(int $record): void
    {
        $this->ticket = Ticket::findOrFail($record);
    }

    public string $newMessage = '';

public function sendMessage(): void
{
    Message::create([
        'ticket_id' => $this->ticket->id,
        'user_id' => Auth::id(),
        'message' => $this->newMessage,
    ]);

    $this->newMessage = '';
}
}
