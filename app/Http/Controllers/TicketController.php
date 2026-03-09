<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Service;
use App\Models\User;
use App\Notifications\TicketCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Affiche le formulaire de création de ticket.
     */public function index(Request $request)
{
    $query = Ticket::with(['user', 'service']);

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $tickets = $query->latest()->paginate(10);

    return view('admin.tickets.index', compact('tickets'));
}

    public function create()
    {
        $services = Service::all();
        return view('tickets.create', compact('services'));
    }

    /**
     * Enregistre le ticket + fichiers joints + notifie les agents.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id'     => 'required|exists:services,id',
            'subject'        => 'required|string|max:255',
            'message'        => 'required|string',
            'attachment.*'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
        ]);

        $ticket = Ticket::create([
            'user_id'    => Auth::id(),
            'service_id' => $request->service_id,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'status'     => 'ouvert',
        ]);

        // Sauvegarde des fichiers joints
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $ticket->attachments()->create([
                    'file_path' => $file->store('attachments', 'public'),
                ]);
            }
        }

        // 🔔 Notification à tous les agents
        $agents = User::where('role', 'agent')->get();
        foreach ($agents as $agent) {
            $agent->notify(new TicketCreatedNotification($ticket));
        }

        return redirect()->route('client.tickets.index')
            ->with('success', 'Ticket envoyé avec succès.');
    }
}
