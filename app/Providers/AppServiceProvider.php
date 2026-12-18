<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.navigation'], function (BladeView $view): void {
            if (array_key_exists('sidebarBadges', $view->getData())) {
                return;
            }

            $user = Auth::user();

            if (! $user) {
                $view->with('sidebarBadges', [
                    'approvals' => 0,
                    'notifications' => 0,
                ]);

                return;
            }

            $pendingApprovals = match (true) {
                $user->isHeadOfIt() => Ticket::query()
                    ->where('status', Ticket::STATUS_PENDING_APPROVAL)
                    ->count(),
                $user->isDewan() => Ticket::query()
                    ->where('status', Ticket::STATUS_PENDING_KSR)
                    ->count(),
                default => 0,
            };

            $unreadNotifications = TicketNotification::query()
                ->forUser($user)
                ->unreadFor($user)
                ->count();

            $view->with('sidebarBadges', [
                'approvals' => $pendingApprovals,
                'notifications' => $unreadNotifications,
            ]);
        });
    }
}
