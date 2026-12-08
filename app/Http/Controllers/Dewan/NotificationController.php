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
        $notifications = TicketNotification::query()
            ->forUser($request->user())
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->get();

        return view('dewan.notifications.index', [
            'notifications' => $notifications,
        ]);
    }

    public function show(TicketNotification $notification): View
    {
        $notification->load(['ticket.user', 'sender']);

        return view('dewan.notifications.show', [
            'notification' => $notification,
        ]);
    }

    public function destroy(TicketNotification $notification): RedirectResponse
    {
        $notification->delete();

        return redirect()
            ->route('dewan.notifications.index')
            ->with('status', 'Notifikasi berhasil dihapus.');
    }
}
