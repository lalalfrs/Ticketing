<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->with(['user', 'application:id,name'])
            ->latest()
            ->get();

        $allowedStatuses = ['all', 'pending', 'in_progress', 'completed', 'rejected'];
        $requestedStatus = (string) $request->query('status', 'all');
        $initialStatus = in_array($requestedStatus, $allowedStatuses, true) ? $requestedStatus : 'all';

        return view('dewan.history.index', [
            'tickets' => $tickets,
            'initialStatus' => $initialStatus,
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['user', 'application:id,name']);

        return view('dewan.history.show', [
            'ticket' => $ticket,
        ]);
    }
}
