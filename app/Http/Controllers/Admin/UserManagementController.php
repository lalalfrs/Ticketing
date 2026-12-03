<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreManagedUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->latest()
            ->get();

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function store(StoreManagedUserRequest $request): RedirectResponse
    {
        $username = $request->validated('username');
        $email = $this->generateUniqueEmail($username);

        $createdUser = User::create([
            'name' => $username,
            'username' => $username,
            'email' => $email,
            'role' => $request->validated('role'),
            'password' => $request->validated('password'),
        ]);

        $createdUser->forceFill(['email_verified_at' => now()])->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun sudah bisa digunakan');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['delete_user' => 'Akun yang sedang aktif digunakan tidak dapat dihapus.']);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun terhapus');
    }

    private function generateUniqueEmail(string $username): string
    {
        $base = "{$username}@ticketing.test";

        if (! User::query()->where('email', $base)->exists()) {
            return $base;
        }

        $counter = 1;
        while (User::query()->where('email', "{$username}{$counter}@ticketing.test")->exists()) {
            $counter++;
        }

        return "{$username}{$counter}@ticketing.test";
    }
}
