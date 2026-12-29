<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function show(Ticket $ticket)
    {
        // Pastikan tiket milik pengguna yang sedang login
        abort_if($ticket->user_id !== auth()->id(), 403);

        return view('tickets.show', compact('ticket'));
    }
}