<?php

namespace App\Http\Controllers\ItHead;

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

        return view('it-head.notifications.index', [
            'notifications' => $notifications,
            'unreadNotificationIds' => $unreadNotificationIds,
        ]);
    }

    public function show(Request $request, TicketNotification $notification): View
    {
        abort_unless($notification->isAccessibleBy($request->user()), 403);

        $notification->markAsReadFor($request->user());
        $notification->load(['ticket.user', 'sender']);

        return view('it-head.notifications.show', [
            'notification' => $notification,
        ]);
    }

    public function destroy(Request $request, TicketNotification $notification): RedirectResponse
    {
        abort_unless($notification->isAccessibleBy($request->user()), 403);

        $notification->delete();

        if ($request->input('redirect_to') === 'dashboard') {
            return redirect()
                ->route('dashboard')
                ->with('status', 'Notifikasi dihapus');
        }

        return redirect()
            ->route('it-head.notifications.index')
            ->with('status', 'Notifikasi dihapus');
    }
}
