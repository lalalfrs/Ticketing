<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTicketProgressRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketTrackingController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->with('user')
            ->latest()
            ->get();

        return view('admin.tickets.tracking', [
            'tickets' => $tickets,
        ]);
    }

    public function updateProgress(UpdateTicketProgressRequest $request, Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isInProgress()) {
            return redirect()
                ->route('admin.tickets.show', $ticket)
                ->with('status', 'Tiket sudah berstatus selesai.');
        }

        $ticket->update([
            'progress_note' => $request->validated('progress_note'),
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        return redirect()
            ->route('admin.tickets.tracking')
            ->with('status', "Progres tiket {$ticket->ticket_code} diperbarui (Status: In Progress).");
    }

    public function complete(Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isCompleted()) {
            $ticket->update([
                'status' => Ticket::STATUS_SELESAI,
                'completed_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('status', "Status tiket {$ticket->ticket_code} diubah menjadi Selesai.");
    }

    public function show(Ticket $ticket): View|RedirectResponse
    {
        if (! $ticket->isCompleted()) {
            return redirect()
                ->route('admin.tickets.tracking')
                ->with('status', "Tiket {$ticket->ticket_code} masih dalam pengerjaan.");
        }

        $ticket->load('user');

        return view('admin.tickets.show', [
            'ticket' => $ticket,
        ]);
    }
}
