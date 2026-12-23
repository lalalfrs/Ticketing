<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Ticket;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordUserActivity
{
    /**
     * Record authenticated web route visits and actions across all roles.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userBefore = $request->user();

        $response = $next($request);

        $userAfter = $request->user();

        // Skip unauthenticated requests, auth transitions (logged in controller), JSON lookups, and error responses.
        if (! $userBefore || ! $userAfter || $request->expectsJson()) {
            return $response;
        }

        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        if ($request->hasSession() && $request->session()->has('errors')) {
            return $response;
        }

        if ($request->routeIs('home', 'home.login', 'login', 'logout', 'applications.list')
            || $request->is('login', 'logout', 'up')) {
            return $response;
        }

        $route = $request->route();
        $routeName = $route?->getName();
        $method = strtoupper($request->method());
        $basePath = '/'.ltrim($request->path(), '/');
        $queryString = $request->getQueryString();
        $fullPath = $queryString ? "{$basePath}?{$queryString}" : $basePath;

        [$action, $description] = $this->describeActivity($request, $routeName, $method, $basePath);

        ActivityLog::recordSafe([
            'user_id' => $userAfter->id,
            'action' => $action,
            'method' => $method,
            'route_name' => $routeName ? mb_substr($routeName, 0, 120) : null,
            'path' => mb_substr($fullPath, 0, 255),
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return $response;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function describeActivity(Request $request, ?string $routeName, string $method, string $basePath): array
    {
        $ticketCode = $this->resolveTicketLabel($request);
        $targetUser = $this->resolveUserLabel($request);
        $applicationName = $this->resolveApplicationLabel($request);

        $mapped = match ($routeName) {
            'dashboard' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Dashboard'],
            'profile.show' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Detail Profil'],
            'profile.sessions' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Sesi Aktif'],
            'profile.edit' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Pengaturan Profil'],
            'profile.update' => [ActivityLog::ACTION_UPDATE, 'Memperbarui informasi profil'],
            'password.update' => [ActivityLog::ACTION_UPDATE, 'Memperbarui kata sandi akun'],

            'applications.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Aplikasi'],
            'applications.store' => [ActivityLog::ACTION_CREATE, 'Menambahkan aplikasi baru'],
            'applications.update' => [ActivityLog::ACTION_UPDATE, "Memperbarui aplikasi{$applicationName}"],
            'applications.destroy' => [ActivityLog::ACTION_DELETE, "Menghapus aplikasi{$applicationName}"],

            'admin.tickets.tracking' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Ticket Tracking'],
            'admin.tickets.show' => [ActivityLog::ACTION_VISIT, "Membuka detail ticket{$ticketCode}"],
            'admin.tickets.progress' => [ActivityLog::ACTION_UPDATE, "Memperbarui progres ticket{$ticketCode}"],
            'admin.tickets.complete' => [ActivityLog::ACTION_COMPLETE, "Menandai selesai ticket{$ticketCode}"],
            'admin.activity-logs.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Activity Logs'],
            'admin.tickets.history' => [ActivityLog::ACTION_VISIT, 'Membuka halaman History Ticket'],
            'admin.notifications.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Notifikasi'],
            'admin.notifications.store' => [ActivityLog::ACTION_CREATE, 'Mengirim notifikasi tindak lanjut'],
            'admin.notifications.destroy' => [ActivityLog::ACTION_DELETE, 'Menghapus notifikasi'],
            'admin.users.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Pengguna'],
            'admin.users.store' => [ActivityLog::ACTION_CREATE, 'Menambahkan akun pengguna baru'],
            'admin.users.destroy' => [ActivityLog::ACTION_DELETE, "Menghapus akun pengguna{$targetUser}"],

            'staff.tickets.create' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Membuat Ticket'],
            'staff.tickets.store' => [ActivityLog::ACTION_CREATE, 'Mengajukan ticket baru'],
            'staff.tickets.show' => [ActivityLog::ACTION_VISIT, "Membuka detail ticket{$ticketCode}"],
            'staff.tickets.complete' => [ActivityLog::ACTION_COMPLETE, "Menandai selesai ticket{$ticketCode}"],
            'staff.tickets.history' => [ActivityLog::ACTION_VISIT, 'Membuka halaman History & Ticket Tracker'],
            'staff.help-center.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Pusat Bantuan'],
            'staff.account.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Akun & Password'],
            'staff.notifications.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Notifikasi'],

            'it-head.tickets.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Ticket (Kepala Staff IT)'],
            'it-head.tickets.approve' => [ActivityLog::ACTION_APPROVE, "Menyetujui ticket{$ticketCode} (Kepala Staff IT)"],
            'it-head.tickets.reject' => [ActivityLog::ACTION_REJECT, "Menolak ticket{$ticketCode} (Kepala Staff IT)"],
            'it-head.tickets.rejected' => [ActivityLog::ACTION_VISIT, "Melihat detail ticket ditolak{$ticketCode}"],
            'it-head.monitoring.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Monitoring Ticket'],
            'it-head.monitoring.show' => [ActivityLog::ACTION_VISIT, "Membuka detail tugas{$ticketCode}"],
            'it-head.approvals.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Persetujuan Permintaan (Kepala Staff IT)'],
            'it-head.approvals.approve' => [ActivityLog::ACTION_APPROVE, "Menyetujui permintaan ticket{$ticketCode} (Kepala Staff IT)"],
            'it-head.approvals.reject' => [ActivityLog::ACTION_REJECT, "Menolak permintaan ticket{$ticketCode} (Kepala Staff IT)"],
            'it-head.tickets.create' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Pembuatan Ticket (Kepala Staff IT)'],
            'it-head.tickets.store' => [ActivityLog::ACTION_CREATE, 'Mengajukan ticket baru (Kepala Staff IT)'],
            'it-head.tickets.complete' => [ActivityLog::ACTION_COMPLETE, "Menandai selesai ticket{$ticketCode}"],
            'it-head.notifications.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Notifikasi (Kepala Staff IT)'],
            'it-head.notifications.show' => [ActivityLog::ACTION_VISIT, 'Membuka detail notifikasi'],
            'it-head.notifications.destroy' => [ActivityLog::ACTION_DELETE, 'Menghapus notifikasi'],

            'dewan.dashboard' => [ActivityLog::ACTION_VISIT, 'Membuka Dashboard Kepala KSR'],
            'dewan.tickets.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Ticket (Kepala KSR)'],
            'dewan.tickets.show' => [ActivityLog::ACTION_VISIT, "Membuka detail ticket{$ticketCode} (Kepala KSR)"],
            'dewan.tickets.rejected' => [ActivityLog::ACTION_VISIT, "Melihat detail ticket ditolak{$ticketCode} (Kepala KSR)"],
            'dewan.approvals.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Persetujuan Permintaan (Kepala KSR)'],
            'dewan.approvals.approve' => [ActivityLog::ACTION_APPROVE, "Menyetujui permintaan ticket{$ticketCode} (Kepala KSR)"],
            'dewan.approvals.reject' => [ActivityLog::ACTION_REJECT, "Menolak permintaan ticket{$ticketCode} (Kepala KSR)"],
            'dewan.history.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman History Ticket (Kepala KSR)'],
            'dewan.history.show' => [ActivityLog::ACTION_VISIT, "Membuka detail history ticket{$ticketCode}"],
            'dewan.notifications.index' => [ActivityLog::ACTION_VISIT, 'Membuka halaman Manajemen Notifikasi (Kepala KSR)'],
            'dewan.notifications.show' => [ActivityLog::ACTION_VISIT, 'Membuka detail notifikasi'],
            'dewan.notifications.destroy' => [ActivityLog::ACTION_DELETE, 'Menghapus notifikasi'],

            default => null,
        };

        if ($mapped !== null) {
            return $mapped;
        }

        return match ($method) {
            'POST' => [ActivityLog::ACTION_CREATE, "Mengirim data ke {$basePath}"],
            'PUT', 'PATCH' => [ActivityLog::ACTION_UPDATE, "Memperbarui data di {$basePath}"],
            'DELETE' => [ActivityLog::ACTION_DELETE, "Menghapus data di {$basePath}"],
            default => [ActivityLog::ACTION_VISIT, "Membuka halaman {$basePath}"],
        };
    }

    private function resolveTicketLabel(Request $request): string
    {
        $ticket = $request->route('ticket');

        if ($ticket instanceof Ticket && filled($ticket->ticket_code)) {
            return ' '.$ticket->ticket_code;
        }

        return '';
    }

    private function resolveUserLabel(Request $request): string
    {
        $user = $request->route('user');

        if ($user instanceof User && filled($user->username)) {
            return ' '.$user->username;
        }

        return '';
    }

    private function resolveApplicationLabel(Request $request): string
    {
        $application = $request->route('application');

        if ($application instanceof Application && filled($application->name)) {
            return ' '.$application->name;
        }

        return '';
    }
}
