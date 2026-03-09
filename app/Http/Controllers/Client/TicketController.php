<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->with('service')
            ->latest()
            ->get();

        return view('client.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        // Vérifie que le ticket appartient bien au client connecté
        abort_unless($ticket->user_id === Auth::id(), 403);

        $ticket->load('service', 'attachments', 'responses.user');
        return view('client.tickets.show', compact('ticket'));
    }
}
