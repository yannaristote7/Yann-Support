<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Affiche la liste des clients
     */
    public function index()
    {
        $clients = User::where('role', 'client')
            ->latest()
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }
}
