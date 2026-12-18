<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketNotificationRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationManagementController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = TicketNotification::query()
            ->with(['ticket', 'sender', 'recipient'])
            ->latest('sent_at')
            ->get();

        $unreadNotificationIds = TicketNotification::markAllAsReadFor($request->user());

        $pendingTickets = Ticket::query()
            ->where('status', Ticket::STATUS_IN_PROGRESS)
            ->latest()
            ->get();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'unreadNotificationIds' => $unreadNotificationIds,
            'pendingTickets' => $pendingTickets,
        ]);
    }

    public function store(StoreTicketNotificationRequest $request): RedirectResponse
    {
        $notification = TicketNotification::create([
            'ticket_id' => $request->validated('ticket_id'),
            'sent_by' => $request->user()?->id,
            'message' => $request->validated('message'),
            'sent_at' => now(),
        ]);

        $notification->markAsReadFor($request->user());

        return redirect()
            ->route('admin.notifications.index')
            ->with('status', 'Notifikasi terkirim');
    }

    public function destroy(TicketNotification $notification): RedirectResponse
    {
        $notification->delete();

        return redirect()
            ->route('admin.notifications.index')
            ->with('status', 'Notifikasi dihapus');
    }
}
