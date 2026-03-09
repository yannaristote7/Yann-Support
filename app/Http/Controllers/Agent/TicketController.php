<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Notifications\TicketRepliedNotification;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Liste des tickets à traiter (vue agent).
     */
    public function index()
    {
        $tickets = Ticket::with('user', 'service')->latest()->get();

        return view('agent.tickets.index', compact('tickets'));
    }

    /**
     * Affiche un ticket en détail avec pièces jointes et réponses.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load('user', 'service', 'attachments', 'responses.user');

        return view('agent.tickets.show', compact('ticket'));
    }

    /**
     * Enregistre la réponse d’un agent à un ticket.
     */
    public function respond(Request $request, Ticket $ticket)
{
    $request->validate([
        'message' => 'required|string',
        'status'  => 'required|in:ouvert,en_attente,resolu',
    ]);

    // Créer la réponse
    TicketResponse::create([
        'ticket_id' => $ticket->id,
        'user_id' => auth::id(),
        'message' => $request->message,
    ]);

    // Mettre à jour le statut du ticket
    $ticket->update(['status' => $request->status]);

    // ✅ Notifier le client par email
    $ticket->user->notify(new TicketRepliedNotification($ticket));

    return back()->with('success', 'Réponse envoyée et client notifié.');
}

}
