<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $dummyUsers = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@ticketing.test',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Staff Ticketing',
                'username' => 'staff',
                'email' => 'staff@ticketing.test',
                'role' => User::ROLE_STAFF,
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Head of IT',
                'username' => 'HeadOfIT',
                'email' => 'headofit@ticketing.test',
                'role' => User::ROLE_HEAD_OF_IT,
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Kepala KSR',
                'username' => 'dewan',
                'email' => 'dewan@ticketing.test',
                'role' => User::ROLE_DEWAN,
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'User Demo',
                'username' => 'user',
                'email' => 'user@ticketing.test',
                'role' => User::ROLE_USER,
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($dummyUsers as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        $this->call(ApplicationSeeder::class);
    }
}
