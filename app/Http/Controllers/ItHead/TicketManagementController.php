<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveTicketRequest;
use App\Http\Requests\RejectTicketRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketManagementController extends Controller
{
    public function index(Request $request): View
    {
        $selectedTab = (string) $request->query('filter', 'belum_disetujui');
        $allowedTabs = ['belum_disetujui', 'disetujui', 'direject'];

        if (! in_array($selectedTab, $allowedTabs, true)) {
            $selectedTab = 'belum_disetujui';
        }

        $statusFilter = match ($selectedTab) {
            'disetujui' => Ticket::STATUS_PENDING_KSR,
            'direject' => Ticket::STATUS_REJECTED_IT_HEAD,
            default => Ticket::STATUS_PENDING_APPROVAL,
        };

        $tickets = Ticket::query()
            ->with('user')
            ->where('status', $statusFilter)
            ->latest()
            ->get();

        $counts = [
            'belum_disetujui' => Ticket::query()->where('status', Ticket::STATUS_PENDING_APPROVAL)->count(),
            'disetujui' => Ticket::query()->where('status', Ticket::STATUS_PENDING_KSR)->count(),
            'direject' => Ticket::query()->where('status', Ticket::STATUS_REJECTED_IT_HEAD)->count(),
        ];

        return view('it-head.tickets.index', [
            'tickets' => $tickets,
            'selectedTab' => $selectedTab,
            'counts' => $counts,
        ]);
    }

    public function approve(ApproveTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $redirectToDetail = $request->input('redirect_to') === 'detail';

        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->to($redirectToDetail ? route('it-head.monitoring.show', $ticket) : route('it-head.tickets.index'))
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
            ->to($redirectToDetail ? route('it-head.monitoring.show', $ticket) : route('it-head.tickets.index', ['filter' => 'disetujui']))
            ->with('status', "Ticket {$ticket->ticket_code} sudah disetujui Kepala Staff IT. Ticket lanjut ke persetujuan Kepala KSR.");
    }

    public function reject(RejectTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $redirectToDetail = $request->input('redirect_to') === 'detail';

        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->to($redirectToDetail ? route('it-head.monitoring.show', $ticket) : route('it-head.tickets.index'))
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
            ->to($redirectToDetail ? route('it-head.monitoring.show', $ticket) : route('it-head.tickets.rejected', $ticket))
            ->with('status', "Ticket {$ticket->ticket_code} tidak disetujui (Ticket rejected by Kepala Staff IT).");
    }

    public function showRejected(Ticket $ticket): View|RedirectResponse
    {
        if (! $ticket->isRejectedByItHead()) {
            return redirect()->route('it-head.tickets.index', ['filter' => 'direject']);
        }

        $ticket->load('user');

        return view('it-head.tickets.rejected', [
            'ticket' => $ticket,
        ]);
    }
}
