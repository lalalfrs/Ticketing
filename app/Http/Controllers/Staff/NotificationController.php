<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\TicketNotification;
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

        return view('staff.notifications.index', [
            'notifications' => $notifications,
            'unreadNotificationIds' => $unreadNotificationIds,
        ]);
    }
}
