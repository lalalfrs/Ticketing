<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $sessionResult = $this->fetchActiveSessions($request);

        return view('profile.show', [
            'user' => $user,
            'roleMeta' => $this->resolveRoleMetadata($user),
            'sessions' => $sessionResult['items'],
            'sessionError' => $sessionResult['error'],
        ]);
    }

    public function sessions(Request $request): JsonResponse
    {
        $sessionResult = $this->fetchActiveSessions($request);

        if ($sessionResult['error'] !== null) {
            return response()->json([
                'message' => $sessionResult['error'],
            ], 500);
        }

        return response()->json([
            'sessions' => $sessionResult['items'],
        ]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'roleMeta' => $this->resolveRoleMetadata($user),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * @return array{label: string, scope: string}
     */
    private function resolveRoleMetadata(User $user): array
    {
        return match ($user->username) {
            'admin' => [
                'label' => 'Administrator Sistem',
                'scope' => 'Kelola operasional akademik, pantau jadwal perkuliahan, dan akses laporan institusi.',
            ],
            'staff' => [
                'label' => 'Staf Ticketing & Akademik',
                'scope' => 'Pantau ticket layanan mahasiswa, jadwal perkuliahan harian, serta materi dan presensi.',
            ],
            default => [
                'label' => 'Pengguna Internal',
                'scope' => 'Akses ringkasan jadwal, presensi, dan modul akademik pada periode aktif.',
            ],
        };
    }

    /**
     * @return array{items: list<array{device: string, ip_address: string, last_active: string, is_current: bool}>, error: ?string}
     */
    private function fetchActiveSessions(Request $request): array
    {
        try {
            if (! Schema::hasTable('sessions')) {
                return ['items' => [], 'error' => null];
            }

            $currentSessionId = $request->hasSession() ? $request->session()->getId() : '';

            $rows = DB::table('sessions')
                ->where('user_id', $request->user()->id)
                ->orderByDesc('last_activity')
                ->limit(10)
                ->get(['id', 'ip_address', 'user_agent', 'last_activity']);

            $items = $rows->map(function (object $row) use ($currentSessionId): array {
                $lastActive = Carbon::createFromTimestamp((int) $row->last_activity)
                    ->locale('id')
                    ->diffForHumans();

                return [
                    'device' => $this->describeUserAgent($row->user_agent),
                    'ip_address' => $row->ip_address ?: 'Tidak tercatat',
                    'last_active' => $lastActive,
                    'is_current' => $row->id === $currentSessionId,
                ];
            })->values()->all();

            return ['items' => $items, 'error' => null];
        } catch (Throwable) {
            return [
                'items' => [],
                'error' => 'Gagal membaca daftar sesi aktif dari basis data.',
            ];
        }
    }

    private function describeUserAgent(?string $userAgent): string
    {
        if ($userAgent === null || trim($userAgent) === '') {
            return 'Peramban tidak dikenal';
        }

        $os = match (true) {
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Macintosh'), str_contains($userAgent, 'Mac OS') => 'macOS',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'iPhone'), str_contains($userAgent, 'iPad') => 'iOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Perangkat Lain',
        };

        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Microsoft Edge',
            str_contains($userAgent, 'Chrome/') && ! str_contains($userAgent, 'Chromium') => 'Google Chrome',
            str_contains($userAgent, 'Firefox/') => 'Mozilla Firefox',
            str_contains($userAgent, 'Safari/') && ! str_contains($userAgent, 'Chrome/') => 'Safari',
            default => 'Peramban Web',
        };

        return "{$browser} pada {$os}";
    }
}
