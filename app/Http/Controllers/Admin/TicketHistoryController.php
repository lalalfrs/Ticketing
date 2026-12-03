<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketHistoryController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->with('user')
            ->latest()
            ->get();

        return view('admin.tickets.history', [
            'tickets' => $tickets,
        ]);
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()
            ->route('admin.tickets.history')
            ->with('status', 'History berhasil dihapus');
    }
}
