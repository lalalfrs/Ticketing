<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user?->isDewan()) {
            return redirect()->route('dewan.dashboard');
        }

        if ($user?->isAdmin()) {
            return view('dashboard', [
                'adminStats' => [
                    'pending_tickets' => Ticket::query()->whereIn('status', [
                        Ticket::STATUS_PENDING_APPROVAL,
                        Ticket::STATUS_PENDING_KSR,
                    ])->count(),
                    'in_progress_tickets' => Ticket::query()->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
                    'completed_tickets' => Ticket::query()->where('status', Ticket::STATUS_SELESAI)->count(),
                    'rejected_tickets' => Ticket::query()->whereIn('status', [
                        Ticket::STATUS_REJECTED_IT_HEAD,
                        'rejected_ksr',
                    ])->count(),
                    'total_notifications' => TicketNotification::query()->count(),
                    'total_users' => User::query()->count(),
                ],
                'recentTickets' => Ticket::query()->with(['user', 'application:id,name'])->latest()->limit(8)->get(),
                'recentLogs' => ActivityLog::query()->with('user')->latest('created_at')->limit(5)->get(),
                'recentNotifications' => TicketNotification::query()->with(['ticket', 'sender', 'recipient'])->latest('sent_at')->limit(5)->get(),
                'unreadNotificationIds' => TicketNotification::unreadIdsFor($user),
            ]);
        }

        if ($user?->isStaff()) {
            $staffTickets = Ticket::query()
                ->with('application:id,name')
                ->where('user_id', $user->id)
                ->latest()
                ->limit(50)
                ->get();

            $pendingStatuses = [
                Ticket::STATUS_PENDING_APPROVAL,
                Ticket::STATUS_PENDING_KSR,
            ];

            $inProgressStatuses = [
                Ticket::STATUS_BELUM_DIKERJAKAN,
                Ticket::STATUS_IN_PROGRESS,
            ];

            $rejectedStatuses = [
                Ticket::STATUS_REJECTED_IT_HEAD,
                'rejected_ksr',
            ];

            $requestedStatus = (string) $request->query('status', 'all');
            $allowedStatusFilters = ['all', 'pending', 'in_progress', 'completed'];

            return view('dashboard', [
                'staffStats' => [
                    'pending_approval' => Ticket::query()
                        ->where('user_id', $user->id)
                        ->whereIn('status', $pendingStatuses)
                        ->count(),
                    'in_progress' => Ticket::query()
                        ->where('user_id', $user->id)
                        ->whereIn('status', $inProgressStatuses)
                        ->count(),
                    'completed' => Ticket::query()
                        ->where('user_id', $user->id)
                        ->where('status', Ticket::STATUS_SELESAI)
                        ->count(),
                    'rejected' => Ticket::query()
                        ->where('user_id', $user->id)
                        ->whereIn('status', $rejectedStatuses)
                        ->count(),
                    'notifications' => TicketNotification::query()->forUser($user)->count(),
                    'total_tickets' => Ticket::query()->where('user_id', $user->id)->count(),
                ],
                'staffTickets' => $staffTickets,
                'staffInitialQuery' => trim((string) $request->query('q', '')),
                'staffInitialStatus' => in_array($requestedStatus, $allowedStatusFilters, true) ? $requestedStatus : 'all',
                'staffRecentNotifications' => TicketNotification::query()->forUser($user)->with(['ticket', 'sender'])->latest('sent_at')->limit(5)->get(),
                'unreadNotificationIds' => TicketNotification::unreadIdsFor($user),
            ]);
        }

        if ($user?->isHeadOfIt()) {
            $trackedTickets = Ticket::query()->with(['user', 'application:id,name'])->latest()->get();

            return view('dashboard', [
                'itHeadTrackedTickets' => $trackedTickets,
                'itHeadStats' => [
                    'pending_approval' => $trackedTickets->where('status', Ticket::STATUS_PENDING_APPROVAL)->count(),
                    'pending_ksr' => $trackedTickets->where('status', Ticket::STATUS_PENDING_KSR)->count(),
                    'in_progress' => $trackedTickets->whereIn('status', [
                        Ticket::STATUS_BELUM_DIKERJAKAN,
                        Ticket::STATUS_IN_PROGRESS,
                    ])->count(),
                    'completed' => $trackedTickets->where('status', Ticket::STATUS_SELESAI)->count(),
                    'rejected' => $trackedTickets->whereIn('status', [
                        Ticket::STATUS_REJECTED_IT_HEAD,
                        'rejected_ksr',
                    ])->count(),
                ],
                'itHeadHistoryTasks' => Ticket::query()
                    ->with(['user', 'application:id,name'])
                    ->where('status', Ticket::STATUS_SELESAI)
                    ->latest('completed_at')
                    ->get(),
                'itHeadNotifications' => TicketNotification::query()
                    ->forUser($user)
                    ->with(['ticket', 'sender'])
                    ->latest('sent_at')
                    ->get(),
                'unreadNotificationIds' => TicketNotification::unreadIdsFor($user),
            ]);
        }

        return view('dashboard');
    }
}
