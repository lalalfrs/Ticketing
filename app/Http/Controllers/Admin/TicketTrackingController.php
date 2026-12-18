<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteTicketRequest;
use App\Http\Requests\UpdateTicketProgressRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketTrackingController extends Controller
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

        return view('admin.tickets.tracking', [
            'tickets' => $tickets,
            'initialStatus' => $initialStatus,
        ]);
    }

    public function updateProgress(UpdateTicketProgressRequest $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->isCompleted()) {
            return redirect()
                ->route('admin.tickets.show', $ticket)
                ->with('status', 'Ticket sudah berstatus Selesai.');
        }

        if (! $ticket->isInProgress()) {
            return redirect()
                ->route('admin.tickets.tracking')
                ->with('status', "Ticket {$ticket->ticket_code} belum berstatus In Progress karena masih menunggu proses approval.");
        }

        $progressNote = (string) $request->validated('progress_note');

        $ticket->update([
            'progress_note' => $progressNote,
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        TicketNotification::notifyProgressUpdated($ticket, $request->user(), $progressNote);

        return redirect()
            ->route('admin.tickets.tracking')
            ->with('status', "Progres ticket {$ticket->ticket_code} diperbarui (Status: In Progress).");
    }

    public function complete(CompleteTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->isCompleted()) {
            return redirect()
                ->route('admin.tickets.show', $ticket)
                ->with('status', "Ticket {$ticket->ticket_code} sudah berstatus Selesai.");
        }

        if (! $ticket->isInProgress()) {
            return redirect()
                ->route('admin.tickets.tracking')
                ->with('status', "Ticket {$ticket->ticket_code} belum dapat diselesaikan sebelum disetujui hingga berstatus In Progress.");
        }

        $completedAt = now();
        $completionComment = (string) $request->validated('completion_comment');

        $ticket->update([
            'status' => Ticket::STATUS_SELESAI,
            'completion_comment' => $completionComment,
            'completed_at' => $completedAt,
        ]);

        TicketNotification::notifyCompleted($ticket, $request->user(), $completionComment, $completedAt);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('status', "Status ticket {$ticket->ticket_code} diubah menjadi Selesai.");
    }

    public function show(Ticket $ticket): View|RedirectResponse
    {
        if (! $ticket->isCompleted()) {
            return redirect()
                ->route('admin.tickets.tracking')
                ->with('status', "Ticket {$ticket->ticket_code} masih dalam pengerjaan.");
        }

        $ticket->load('user');

        return view('admin.tickets.show', [
            'ticket' => $ticket,
        ]);
    }
}
