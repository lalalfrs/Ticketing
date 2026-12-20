<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveTicketRequest;
use App\Http\Requests\RejectTicketRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalRequestController extends Controller
{
    public function index(): View
    {
        $pendingTickets = Ticket::query()
            ->with('user')
            ->where('status', Ticket::STATUS_PENDING_APPROVAL)
            ->latest()
            ->get();

        return view('it-head.approvals.index', [
            'pendingTickets' => $pendingTickets,
        ]);
    }

    public function approve(ApproveTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->route('it-head.approvals.index')
                ->with('status', "Ticket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $decidedAt = now();
        $approvalComment = trim((string) ($request->validated('approval_comment') ?? ''));

        $ticket->update([
            'estimated_duration' => $request->validated('estimated_duration'),
            'urgency' => $request->validated('urgency'),
            'complexity' => $request->validated('complexity'),
            'it_head_approval_comment' => $approvalComment !== '' ? $approvalComment : null,
            'status' => Ticket::STATUS_PENDING_KSR,
            'progress_note' => 'Sedang diajukan kepada Kepala KSR',
            'it_head_decided_at' => $decidedAt,
            'rejection_reason' => null,
        ]);

        TicketNotification::notifyItHeadApproved($ticket, $request->user(), $decidedAt);

        return redirect()
            ->route('it-head.approvals.index')
            ->with('status', "Ticket {$ticket->ticket_code} disetujui Kepala Staff IT dan lanjut ke proses persetujuan Kepala KSR.");
    }

    public function reject(RejectTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->route('it-head.approvals.index')
                ->with('status', "Ticket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $decidedAt = now();
        $reason = (string) $request->validated('rejection_reason');

        $ticket->update([
            'status' => Ticket::STATUS_REJECTED_IT_HEAD,
            'progress_note' => 'Ticket rejected by Kepala Staff IT',
            'rejection_reason' => $reason,
            'it_head_decided_at' => $decidedAt,
        ]);

        TicketNotification::notifyItHeadRejected($ticket, $request->user(), $reason, $decidedAt);

        return redirect()
            ->route('it-head.approvals.index')
            ->with('status', "Ticket {$ticket->ticket_code} ditolak (Ticket rejected by Kepala Staff IT).");
    }
}
