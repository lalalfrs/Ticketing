<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\TicketNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = TicketNotification::query()
            ->with(['ticket', 'sender'])
            ->latest('sent_at')
            ->get();

        return view('staff.notifications.index', [
            'notifications' => $notifications,
        ]);
    }
}
