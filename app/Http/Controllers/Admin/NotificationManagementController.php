<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketNotificationRequest;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationManagementController extends Controller
{
    public function index(): View
    {
        $notifications = TicketNotification::query()
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->get();

        $pendingTickets = Ticket::query()
            ->where('status', Ticket::STATUS_IN_PROGRESS)
            ->latest()
            ->get();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'pendingTickets' => $pendingTickets,
        ]);
    }

    public function store(StoreTicketNotificationRequest $request): RedirectResponse
    {
        TicketNotification::create([
            'ticket_id' => $request->validated('ticket_id'),
            'sent_by' => $request->user()?->id,
            'message' => $request->validated('message'),
            'sent_at' => now(),
        ]);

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
