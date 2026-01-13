<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class UserTicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('technician')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        // Seguridad: el ticket debe ser del usuario
        abort_if($ticket->user_id !== Auth::id(), 403);

        $ticket->load([
            'form.category',
            'technician',
            'report.products',
        ]);

        return view('user.tickets.show', compact('ticket'));
    }
}

