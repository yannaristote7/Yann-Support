<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::where('role', 'agent')->get();
        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        $agent = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'agent'
        ]);

        // Envoi de l'email avec les identifiants
        Mail::raw("Bonjour,\n\nVotre compte agent a été créé.\n\nEmail : {$request->email}\nMot de passe : {$request->password}\n\nConnectez-vous sur la plateforme YamsDrive.", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject("🎫 Votre compte Agent YamsDrive");
        });

        return redirect()->route('admin.agents.index')->with('success', 'Agent créé avec succès.');
    }

    public function edit(User $agent)
    {
        return view('admin.agents.edit', compact('agent'));
    }

    public function update(Request $request, User $agent)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $agent->id,
        ]);

        $agent->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.agents.index')->with('success', 'Agent mis à jour avec succès.');
    }

    public function resetPassword(User $agent)
    {
        $newPassword = 'agent123'; // tu peux générer un mot de passe aléatoire ici

        $agent->update([
            'password' => Hash::make($newPassword),
        ]);

        // Envoi du nouveau mot de passe par e-mail
        Mail::raw("Bonjour,\n\nVotre mot de passe a été réinitialisé.\nNouveau mot de passe : {$newPassword}", function ($message) use ($agent) {
            $message->to($agent->email)
                    ->subject("🔐 Nouveau mot de passe - YamsSupport");
        });

        return back()->with('success', "Mot de passe réinitialisé. Un e-mail a été envoyé à l'agent.");
    }

    public function respond(Request $request, Ticket $ticket)
{
    $request->validate([
        'response' => 'required|string|max:1000',
    ]);

    $ticket->responses()->create([
        'agent_id' => auth::user()->id,
        'message' => $request->response,
    ]);

    return back()->with('success', 'Réponse envoyée avec succès.');
}
public function destroy(User $agent)
{
    if ($agent->role !== 'agent') {
        return back()->with('error', 'Ce compte n’est pas un agent.');
    }

    $agent->delete();

    return back()->with('success', 'Agent supprimé avec succès.');
}


}
