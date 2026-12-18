<?php

namespace App\Http\Controllers\Dewan;

use App\Http\Controllers\Controller;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $notifications = TicketNotification::query()
            ->forUser($user)
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->get();

        $unreadNotificationIds = TicketNotification::markAllAsReadFor($user);

        return view('dewan.notifications.index', [
            'notifications' => $notifications,
            'unreadNotificationIds' => $unreadNotificationIds,
        ]);
    }

    public function show(Request $request, TicketNotification $notification): View
    {
        abort_unless($notification->isAccessibleBy($request->user()), 403);

        $notification->markAsReadFor($request->user());
        $notification->load(['ticket.user', 'sender']);

        return view('dewan.notifications.show', [
            'notification' => $notification,
        ]);
    }

    public function destroy(Request $request, TicketNotification $notification): RedirectResponse
    {
        abort_unless($notification->isAccessibleBy($request->user()), 403);

        $notification->delete();

        return redirect()
            ->route('dewan.notifications.index')
            ->with('status', 'Notifikasi berhasil dihapus.');
    }
}
