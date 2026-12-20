<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'username', 'email', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_STAFF = 'staff';

    public const ROLE_HEAD_OF_IT = 'head_of_it';

    public const ROLE_DEWAN = 'dewan';

    /** @var list<string> */
    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_HEAD_OF_IT,
        self::ROLE_DEWAN,
        self::ROLE_STAFF,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN || $this->username === self::ROLE_ADMIN;
    }

    public function isStaff(): bool
    {
        if ($this->isAdmin() || $this->isHeadOfIt() || $this->isDewan()) {
            return false;
        }

        return $this->role === self::ROLE_STAFF
            || strtolower((string) $this->username) === self::ROLE_STAFF
            || ! in_array($this->role, self::ROLES, true);
    }

    public function isHeadOfIt(): bool
    {
        return ! $this->isAdmin() && ($this->role === self::ROLE_HEAD_OF_IT || strtolower($this->username) === 'headofit');
    }

    public function isDewan(): bool
    {
        return ! $this->isAdmin() && ($this->role === self::ROLE_DEWAN || strtolower($this->username) === 'dewan');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where(function (Builder $builder): void {
            $builder->where('role', self::ROLE_ADMIN)
                ->orWhereRaw('LOWER(username) = ?', [self::ROLE_ADMIN]);
        });
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeHeadOfIt(Builder $query): Builder
    {
        return $query->where(function (Builder $builder): void {
            $builder->where('role', self::ROLE_HEAD_OF_IT)
                ->orWhereRaw('LOWER(username) = ?', ['headofit']);
        })->where(function (Builder $builder): void {
            $builder->where(function (Builder $inner): void {
                $inner->whereNull('role')->orWhere('role', '!=', self::ROLE_ADMIN);
            })->whereRaw("LOWER(COALESCE(username, '')) != ?", [self::ROLE_ADMIN]);
        });
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeDewan(Builder $query): Builder
    {
        return $query->where(function (Builder $builder): void {
            $builder->where('role', self::ROLE_DEWAN)
                ->orWhereRaw('LOWER(username) = ?', ['dewan']);
        })->where(function (Builder $builder): void {
            $builder->where(function (Builder $inner): void {
                $inner->whereNull('role')->orWhere('role', '!=', self::ROLE_ADMIN);
            })->whereRaw("LOWER(COALESCE(username, '')) != ?", [self::ROLE_ADMIN]);
        });
    }

    public function resolvedRole(): string
    {
        if ($this->isAdmin()) {
            return self::ROLE_ADMIN;
        }

        if ($this->isHeadOfIt()) {
            return self::ROLE_HEAD_OF_IT;
        }

        if ($this->isDewan()) {
            return self::ROLE_DEWAN;
        }

        return self::ROLE_STAFF;
    }

    public function roleBadgeLabel(): string
    {
        return match ($this->resolvedRole()) {
            self::ROLE_ADMIN => 'ADMIN',
            self::ROLE_HEAD_OF_IT => 'KEPALA STAFF IT',
            self::ROLE_DEWAN => 'KEPALA KSR',
            default => 'STAFF',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->resolvedRole()) {
            self::ROLE_ADMIN => 'Administrator Sistem',
            self::ROLE_HEAD_OF_IT => 'Kepala Staff IT',
            self::ROLE_DEWAN => 'Kepala KSR',
            default => 'Staf Ticketing & Akademik',
        };
    }
}
