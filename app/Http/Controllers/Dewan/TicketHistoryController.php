<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketHistoryController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->with('user')
            ->latest()
            ->get();

        return view('dewan.history.index', [
            'tickets' => $tickets,
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('user');

        return view('dewan.history.show', [
            'ticket' => $ticket,
        ]);
    }
}
