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
                    'in_progress_tickets' => Ticket::query()->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
                    'completed_tickets' => Ticket::query()->where('status', Ticket::STATUS_SELESAI)->count(),
                    'total_notifications' => TicketNotification::query()->count(),
                    'total_users' => User::query()->count(),
                ],
                'recentTickets' => Ticket::query()->with('user')->latest()->limit(5)->get(),
                'recentLogs' => ActivityLog::query()->with('user')->latest('created_at')->limit(5)->get(),
                'recentNotifications' => TicketNotification::query()->with(['ticket', 'sender'])->latest('sent_at')->limit(5)->get(),
            ]);
        }

        if ($user?->isStaff()) {
            return view('dashboard', [
                'staffStats' => [
                    'pending_approval' => Ticket::query()->where('user_id', $user->id)->where('status', Ticket::STATUS_PENDING_APPROVAL)->count(),
                    'in_progress' => Ticket::query()->where('user_id', $user->id)->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
                    'completed' => Ticket::query()->where('user_id', $user->id)->where('status', Ticket::STATUS_SELESAI)->count(),
                    'notifications' => TicketNotification::query()->count(),
                ],
                'staffRecentTickets' => Ticket::query()->where('user_id', $user->id)->latest()->limit(5)->get(),
                'staffRecentNotifications' => TicketNotification::query()->with(['ticket', 'sender'])->latest('sent_at')->limit(5)->get(),
            ]);
        }

        if ($user?->isHeadOfIt()) {
            return view('dashboard', [
                'itHeadTrackedTickets' => Ticket::query()->with('user')->latest()->get(),
                'itHeadHistoryTasks' => Ticket::query()
                    ->with('user')
                    ->where('status', Ticket::STATUS_SELESAI)
                    ->latest('completed_at')
                    ->get(),
                'itHeadNotifications' => TicketNotification::query()
                    ->with(['ticket', 'sender'])
                    ->latest('sent_at')
                    ->get(),
            ]);
        }

        return view('dashboard');
    }
}
