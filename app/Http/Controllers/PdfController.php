<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function ticket(Ticket $ticket)
    {
        // Cargamos relaciones necesarias
        $ticket->load([
            'user',
            'technician',
            'form',
        ]);

        return Pdf::loadView('pdf.ticket', compact('ticket'))
            ->stream("ticket_{$ticket->id}.pdf");
    }
}

