<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Affiche tous les tickets du système.
     */
    public function index()
    {
        $tickets = Ticket::with('user', 'service')->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    /**
     * Affiche un ticket en détail (avec pièces jointes et réponses).
     */
    public function show(Ticket $ticket)
    {
        $ticket->load('user', 'service', 'attachments', 'responses.user');
        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Met à jour uniquement le statut d’un ticket.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:ouvert,en_attente,resolu',
        ]);

        $ticket->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Statut du ticket mis à jour.');
    }
}
