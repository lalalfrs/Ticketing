<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketNotification;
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

    public function approve(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->status !== Ticket::STATUS_PENDING_KSR) {
            return redirect()
                ->route('dewan.approvals.index')
                ->with('status', "Ticket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $validated = $request->validate([
            'approval_comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'approval_comment.max' => 'Komentar persetujuan maksimal 1000 karakter.',
        ]);

        $decidedAt = now();
        $approvalComment = trim((string) ($validated['approval_comment'] ?? ''));

        $ticket->update([
            'status' => Ticket::STATUS_IN_PROGRESS,
            'progress_note' => 'Ticket in progress',
            'dewan_approval_comment' => $approvalComment !== '' ? $approvalComment : null,
            'dewan_approved_at' => $decidedAt,
            'rejection_reason' => null,
        ]);

        TicketNotification::notifyDewanApproved($ticket, $request->user(), $decidedAt);

        return redirect()
            ->route('dewan.approvals.index')
            ->with('status', "Ticket {$ticket->ticket_code} disetujui Kepala KSR. Status ticket kini Ticket in progress.");
    }

    public function reject(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->status !== Ticket::STATUS_PENDING_KSR) {
            return redirect()
                ->route('dewan.approvals.index')
                ->with('status', "Ticket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $decidedAt = now();
        $reason = trim((string) ($validated['rejection_reason'] ?? ''));
        $finalReason = $reason !== '' ? $reason : 'Ticket tidak disetujui oleh Kepala KSR.';

        $ticket->update([
            'status' => TicketManagementController::STATUS_REJECTED_KSR,
            'progress_note' => 'Ticket rejected by Kepala KSR',
            'rejection_reason' => $finalReason,
            'dewan_approved_at' => null,
        ]);

        TicketNotification::notifyDewanRejected($ticket, $request->user(), $finalReason, $decidedAt);

        return redirect()
            ->route('dewan.tickets.rejected', $ticket)
            ->with('status', "Ticket {$ticket->ticket_code} ditolak (Ticket rejected by Kepala KSR).");
    }
}
