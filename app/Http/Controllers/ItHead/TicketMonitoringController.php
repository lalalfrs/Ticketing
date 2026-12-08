<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketMonitoringController extends Controller
{
    /**
     * @var list<string>
     */
    private const MONITORED_STATUSES = [
        Ticket::STATUS_BELUM_DIKERJAKAN,
        Ticket::STATUS_IN_PROGRESS,
        Ticket::STATUS_SELESAI,
    ];

    public function index(Request $request): View
    {
        $selectedLabel = (string) $request->query('label', 'semua');
        $allowedLabels = ['semua', 'belum_dikerjakan', 'sedang_dikerjakan', 'sudah_dikerjakan'];

        if (! in_array($selectedLabel, $allowedLabels, true)) {
            $selectedLabel = 'semua';
        }

        $baseQuery = Ticket::query()
            ->with('user')
            ->where(function ($query) {
                $query->whereNotNull('dewan_approved_at')
                    ->orWhereIn('status', self::MONITORED_STATUSES);
            });

        $filteredQuery = clone $baseQuery;

        if ($selectedLabel === 'belum_dikerjakan') {
            $filteredQuery->where('status', Ticket::STATUS_BELUM_DIKERJAKAN);
        } elseif ($selectedLabel === 'sedang_dikerjakan') {
            $filteredQuery->where('status', Ticket::STATUS_IN_PROGRESS);
        } elseif ($selectedLabel === 'sudah_dikerjakan') {
            $filteredQuery->where('status', Ticket::STATUS_SELESAI);
        }

        $tickets = $filteredQuery->latest()->get();

        $counts = [
            'semua' => (clone $baseQuery)->count(),
            'belum_dikerjakan' => (clone $baseQuery)->where('status', Ticket::STATUS_BELUM_DIKERJAKAN)->count(),
            'sedang_dikerjakan' => (clone $baseQuery)->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
            'sudah_dikerjakan' => (clone $baseQuery)->where('status', Ticket::STATUS_SELESAI)->count(),
        ];

        return view('it-head.monitoring.index', [
            'tickets' => $tickets,
            'selectedLabel' => $selectedLabel,
            'counts' => $counts,
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['user', 'application']);

        return view('it-head.monitoring.show', [
            'ticket' => $ticket,
        ]);
    }
}
