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
        $notifications = TicketNotification::query()
            ->forUser($request->user())
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->get();

        return view('it-head.notifications.index', [
            'notifications' => $notifications,
        ]);
    }

    public function show(TicketNotification $notification): View
    {
        $notification->load(['ticket.user', 'sender']);

        return view('it-head.notifications.show', [
            'notification' => $notification,
        ]);
    }

    public function destroy(Request $request, TicketNotification $notification): RedirectResponse
    {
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
