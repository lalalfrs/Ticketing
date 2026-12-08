<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketManagementController extends Controller
{
    public const STATUS_REJECTED_KSR = 'rejected_ksr';

    public function index(Request $request): View
    {
        $selectedFilter = (string) $request->query('filter', 'semua');
        $allowedFilters = ['semua', 'belum_disetujui', 'disetujui', 'direject'];

        if (! in_array($selectedFilter, $allowedFilters, true)) {
            $selectedFilter = 'semua';
        }

        $fromItHeadStatuses = [
            Ticket::STATUS_PENDING_KSR,
            Ticket::STATUS_IN_PROGRESS,
            self::STATUS_REJECTED_KSR,
            Ticket::STATUS_SELESAI,
        ];

        $query = Ticket::query()->with('user')->whereIn('status', $fromItHeadStatuses);

        match ($selectedFilter) {
            'belum_disetujui' => $query->where('status', Ticket::STATUS_PENDING_KSR),
            'disetujui' => $query->whereIn('status', [Ticket::STATUS_IN_PROGRESS, Ticket::STATUS_SELESAI]),
            'direject' => $query->where('status', self::STATUS_REJECTED_KSR),
            default => null,
        };

        $tickets = $query->latest()->get();

        $counts = [
            'semua' => Ticket::query()->whereIn('status', $fromItHeadStatuses)->count(),
            'belum_disetujui' => Ticket::query()->where('status', Ticket::STATUS_PENDING_KSR)->count(),
            'disetujui' => Ticket::query()->whereIn('status', [Ticket::STATUS_IN_PROGRESS, Ticket::STATUS_SELESAI])->count(),
            'direject' => Ticket::query()->where('status', self::STATUS_REJECTED_KSR)->count(),
        ];

        return view('dewan.tickets.index', [
            'tickets' => $tickets,
            'selectedFilter' => $selectedFilter,
            'counts' => $counts,
        ]);
    }

    /**
     * Route ticket selection according to the Dewan flowchart:
     * pending approval redirects to Persetujuan Permintaan, rejected shows the reject view,
     * and approved shows the in-progress ticket detail.
     */
    public function show(Ticket $ticket): View|RedirectResponse
    {
        if ($ticket->status === Ticket::STATUS_PENDING_KSR) {
            return redirect()
                ->route('dewan.approvals.index', ['ticket' => $ticket->id])
                ->with('status', "Ticket {$ticket->ticket_code} belum disetujui. Silakan tindak lanjuti pada halaman Persetujuan Permintaan.");
        }

        if ($ticket->status === self::STATUS_REJECTED_KSR) {
            return redirect()->route('dewan.tickets.rejected', $ticket);
        }

        $ticket->load('user');

        return view('dewan.tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    public function showRejected(Ticket $ticket): View|RedirectResponse
    {
        if ($ticket->status !== self::STATUS_REJECTED_KSR) {
            return redirect()->route('dewan.tickets.index', ['filter' => 'direject']);
        }

        $ticket->load('user');

        return view('dewan.tickets.rejected', [
            'ticket' => $ticket,
        ]);
    }
}
