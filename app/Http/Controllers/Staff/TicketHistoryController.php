<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->where('user_id', $request->user()->id)
            ->where('status', Ticket::STATUS_SELESAI)
            ->latest('completed_at')
            ->get();

        return view('staff.tickets.history', [
            'tickets' => $tickets,
        ]);
    }

    public function destroy(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->user_id !== $request->user()->id || ! $ticket->isCompleted()) {
            abort(403, 'Anda hanya dapat menghapus history ticket pribadi yang sudah selesai dikerjakan.');
        }

        $ticket->delete();

        return redirect()
            ->route('staff.tickets.history')
            ->with('status', 'Ticket berhasil dihapus.');
    }
}
