<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $fromItHeadStatuses = [
            Ticket::STATUS_PENDING_KSR,
            Ticket::STATUS_IN_PROGRESS,
            TicketManagementController::STATUS_REJECTED_KSR,
            Ticket::STATUS_SELESAI,
        ];

        $stats = [
            'from_it_head' => Ticket::query()->whereIn('status', $fromItHeadStatuses)->count(),
            'pending_ksr' => Ticket::query()->where('status', Ticket::STATUS_PENDING_KSR)->count(),
            'in_progress' => Ticket::query()->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
            'completed' => Ticket::query()->where('status', Ticket::STATUS_SELESAI)->count(),
            'rejected_ksr' => Ticket::query()->where('status', TicketManagementController::STATUS_REJECTED_KSR)->count(),
            'history_total' => Ticket::query()->count(),
            'notifications_total' => TicketNotification::query()->forUser($request->user())->count(),
        ];

        $recentPendingApprovals = Ticket::query()
            ->with(['user', 'application:id,name'])
            ->where('status', Ticket::STATUS_PENDING_KSR)
            ->latest()
            ->limit(6)
            ->get();

        $recentNotifications = TicketNotification::query()
            ->forUser($request->user())
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->limit(5)
            ->get();

        $trackedTickets = Ticket::query()
            ->with(['user', 'application:id,name'])
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('dewan.dashboard', [
            'stats' => $stats,
            'recentPendingApprovals' => $recentPendingApprovals,
            'recentNotifications' => $recentNotifications,
            'unreadNotificationIds' => TicketNotification::unreadIdsFor($request->user()),
            'trackedTickets' => $trackedTickets,
        ]);
    }
}
