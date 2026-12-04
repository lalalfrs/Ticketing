<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalRequestController extends Controller
{
    public function index(Request $request): View
    {
        $pendingTickets = Ticket::query()
            ->with('user')
            ->where('status', Ticket::STATUS_PENDING_KSR)
            ->latest()
            ->get();

        return view('dewan.approvals.index', [
            'pendingTickets' => $pendingTickets,
            'highlightedTicketId' => (int) $request->query('ticket'),
        ]);
    }

    public function approve(Ticket $ticket): RedirectResponse
    {
        if ($ticket->status !== Ticket::STATUS_PENDING_KSR) {
            return redirect()
                ->route('dewan.approvals.index')
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $ticket->update([
            'status' => Ticket::STATUS_IN_PROGRESS,
            'progress_note' => 'Tiket in progress',
            'dewan_approved_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('dewan.approvals.index')
            ->with('status', "Tiket {$ticket->ticket_code} disetujui Kepala KSR. Status tiket kini Tiket in progress.");
    }

    public function reject(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->status !== Ticket::STATUS_PENDING_KSR) {
            return redirect()
                ->route('dewan.approvals.index')
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $reason = trim((string) ($validated['rejection_reason'] ?? ''));

        $ticket->update([
            'status' => TicketManagementController::STATUS_REJECTED_KSR,
            'progress_note' => 'Tiket rejected by kepala ksr',
            'rejection_reason' => $reason !== '' ? $reason : 'Tiket tidak disetujui oleh Kepala KSR (Dewan).',
            'dewan_approved_at' => null,
        ]);

        return redirect()
            ->route('dewan.tickets.rejected', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} ditolak (Tiket rejected by kepala ksr).");
    }
}
