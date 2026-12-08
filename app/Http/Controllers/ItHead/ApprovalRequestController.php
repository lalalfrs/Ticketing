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

        $ticket->update([
            'estimated_duration' => $request->validated('estimated_duration'),
            'urgency' => $request->validated('urgency'),
            'complexity' => $request->validated('complexity'),
            'status' => Ticket::STATUS_PENDING_KSR,
            'progress_note' => 'Sedang diajukan kepada Kepala KSR',
            'it_head_decided_at' => $decidedAt,
            'rejection_reason' => null,
        ]);

        TicketNotification::notifyRequester(
            $ticket,
            $request->user(),
            "Ticket {$ticket->ticket_code} ({$ticket->title}) diterima oleh Kepala Staff IT pada {$decidedAt->locale('id')->translatedFormat('d F Y, H:i')} dan diteruskan ke Kepala KSR. Estimasi: {$ticket->estimated_duration}, Urgensi: {$ticket->urgencyLabel()}, Complexity: {$ticket->complexityLabel()}.",
            $decidedAt,
        );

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

        TicketNotification::notifyRequester(
            $ticket,
            $request->user(),
            "Ticket {$ticket->ticket_code} ({$ticket->title}) ditolak oleh Kepala Staff IT pada {$decidedAt->locale('id')->translatedFormat('d F Y, H:i')}. Alasan: {$reason}",
            $decidedAt,
        );

        return redirect()
            ->route('it-head.approvals.index')
            ->with('status', "Ticket {$ticket->ticket_code} ditolak (Ticket rejected by Kepala Staff IT).");
    }
}
