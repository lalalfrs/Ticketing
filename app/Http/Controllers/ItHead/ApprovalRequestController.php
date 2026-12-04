<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveTicketRequest;
use App\Http\Requests\RejectTicketRequest;
use App\Models\Ticket;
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
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $ticket->update([
            'estimated_duration' => $request->validated('estimated_duration'),
            'urgency' => $request->validated('urgency'),
            'flexibility' => $request->validated('flexibility'),
            'status' => Ticket::STATUS_PENDING_KSR,
            'progress_note' => 'Lanjut ke proses persetujuan kepala KSR',
            'it_head_decided_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('it-head.approvals.index')
            ->with('status', "Tiket {$ticket->ticket_code} disetujui kepala staff IT dan lanjut ke proses persetujuan kepala KSR.");
    }

    public function reject(RejectTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->route('it-head.approvals.index')
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $ticket->update([
            'status' => Ticket::STATUS_REJECTED_IT_HEAD,
            'progress_note' => 'Tiket rejected by kepala staff IT',
            'rejection_reason' => $request->validated('rejection_reason'),
            'it_head_decided_at' => now(),
        ]);

        return redirect()
            ->route('it-head.approvals.index')
            ->with('status', "Tiket {$ticket->ticket_code} ditolak (Tiket rejected by kepala staff IT).");
    }
}
