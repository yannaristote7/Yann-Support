<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
{
    $totalTickets     = \App\Models\Ticket::count();
    $ticketsOuverts   = \App\Models\Ticket::where('status', 'ouvert')->count();
    $ticketsAttente   = \App\Models\Ticket::where('status', 'en_attente')->count();
    $ticketsResolus   = \App\Models\Ticket::where('status', 'resolu')->count();
    $totalAgents      = \App\Models\User::where('role', 'agent')->count();
    $totalClients     = \App\Models\User::where('role', 'client')->count();

    return view('admin.dashboard', compact(
        'totalTickets',
        'ticketsOuverts',
        'ticketsAttente',
        'ticketsResolus',
        'totalAgents',
        'totalClients'
    ));
}
}
