<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()
            ->with('application:id,name')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $allowedStatuses = ['all', 'pending', 'in_progress', 'completed', 'rejected'];
        $requestedStatus = (string) $request->query('status', 'all');
        $initialStatus = in_array($requestedStatus, $allowedStatuses, true) ? $requestedStatus : 'all';

        $counts = [
            'all' => $tickets->count(),
            'pending' => $tickets->filter(fn (Ticket $t): bool => $t->workflowStage()['filterGroup'] === 'pending')->count(),
            'in_progress' => $tickets->filter(fn (Ticket $t): bool => $t->workflowStage()['filterGroup'] === 'in_progress')->count(),
            'completed' => $tickets->filter(fn (Ticket $t): bool => $t->workflowStage()['filterGroup'] === 'completed')->count(),
            'rejected' => $tickets->filter(fn (Ticket $t): bool => $t->workflowStage()['filterGroup'] === 'rejected')->count(),
        ];

        return view('staff.tickets.history', [
            'tickets' => $tickets,
            'initialStatus' => $initialStatus,
            'counts' => $counts,
        ]);
    }
}
