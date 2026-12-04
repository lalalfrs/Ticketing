<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectTicketRequest;
use App\Models\Ticket;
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

    public function approve(Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->route('it-head.tickets.index')
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $ticket->update([
            'status' => Ticket::STATUS_PENDING_KSR,
            'progress_note' => 'Tiket lanjut ke persetujuan kepala KSR',
            'it_head_decided_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('it-head.tickets.index', ['filter' => 'disetujui'])
            ->with('status', "Tiket {$ticket->ticket_code} sudah disetujui kepala staff IT. Tiket lanjut ke persetujuan kepala KSR.");
    }

    public function reject(RejectTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if (! $ticket->isPendingApproval()) {
            return redirect()
                ->route('it-head.tickets.index')
                ->with('status', "Tiket {$ticket->ticket_code} sudah diproses sebelumnya.");
        }

        $ticket->update([
            'status' => Ticket::STATUS_REJECTED_IT_HEAD,
            'progress_note' => 'Tiket rejected by kepala staff IT',
            'rejection_reason' => $request->validated('rejection_reason'),
            'it_head_decided_at' => now(),
        ]);

        return redirect()
            ->route('it-head.tickets.rejected', $ticket)
            ->with('status', "Tiket {$ticket->ticket_code} tidak disetujui (rejected by kepala staff IT).");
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
