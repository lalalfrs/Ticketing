<?php

namespace App\Models;

use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Fillable([
    'user_id',
    'action',
    'method',
    'route_name',
    'path',
    'description',
    'ip_address',
    'user_agent',
    'created_at',
])]
class ActivityLog extends Model
{
    /** @use HasFactory<ActivityLogFactory> */
    use HasFactory;

    public const ACTION_LOGIN = 'login';

    public const ACTION_LOGOUT = 'logout';

    public const ACTION_VISIT = 'visit';

    public const ACTION_CREATE = 'create';

    public const ACTION_UPDATE = 'update';

    public const ACTION_DELETE = 'delete';

    public const ACTION_APPROVE = 'approve';

    public const ACTION_REJECT = 'reject';

    public const ACTION_COMPLETE = 'complete';

    public $timestamps = false;

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function recordSafe(array $attributes): ?self
    {
        try {
            return self::create($attributes);
        } catch (Throwable $firstException) {
            try {
                $fallback = array_intersect_key($attributes, array_flip([
                    'user_id',
                    'action',
                    'ip_address',
                    'user_agent',
                    'created_at',
                ]));

                return self::create($fallback);
            } catch (Throwable $fallbackException) {
                Log::warning('ActivityLog recording skipped due to database issue.', [
                    'action' => $attributes['action'] ?? null,
                    'error' => $firstException->getMessage(),
                    'fallback_error' => $fallbackException->getMessage(),
                ]);

                return null;
            }
        }
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            self::ACTION_LOGIN => 'Login',
            self::ACTION_LOGOUT => 'Logout',
            self::ACTION_VISIT => 'Buka Halaman',
            self::ACTION_CREATE => 'Tambah Data',
            self::ACTION_UPDATE => 'Perbarui Data',
            self::ACTION_DELETE => 'Hapus Data',
            self::ACTION_APPROVE => 'Persetujuan',
            self::ACTION_REJECT => 'Penolakan',
            self::ACTION_COMPLETE => 'Selesai',
            default => ucwords(str_replace('_', ' ', (string) $this->action)),
        };
    }

    public function actionFilterGroup(): string
    {
        return match ($this->action) {
            self::ACTION_LOGIN => 'login',
            self::ACTION_LOGOUT => 'logout',
            self::ACTION_VISIT => 'visit',
            default => 'action',
        };
    }

    public function actionBadgeClass(): string
    {
        return match ($this->action) {
            self::ACTION_LOGIN, self::ACTION_APPROVE, self::ACTION_COMPLETE => 'border-emerald-600/40 bg-emerald-50 text-emerald-900 dark:border-emerald-500/50 dark:bg-emerald-950/60 dark:text-emerald-200',
            self::ACTION_VISIT => 'border-sky-600/40 bg-sky-50 text-sky-900 dark:border-sky-500/50 dark:bg-sky-950/60 dark:text-sky-200',
            self::ACTION_CREATE => 'border-indigo-600/40 bg-indigo-50 text-indigo-900 dark:border-indigo-500/50 dark:bg-indigo-950/60 dark:text-indigo-200',
            self::ACTION_UPDATE => 'border-amber-600/40 bg-amber-50 text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/60 dark:text-amber-200',
            self::ACTION_REJECT, self::ACTION_DELETE => 'border-rose-600/40 bg-rose-50 text-rose-900 dark:border-rose-500/50 dark:bg-rose-950/60 dark:text-rose-200',
            default => 'border-slate-300 bg-slate-100 text-slate-800 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200',
        };
    }

    public function resolvedMethod(): string
    {
        if (filled($this->method)) {
            return strtoupper((string) $this->method);
        }

        return in_array($this->action, [self::ACTION_LOGIN, self::ACTION_LOGOUT], true) ? 'POST' : 'GET';
    }

    public function resolvedPath(): string
    {
        if (filled($this->path)) {
            return (string) $this->path;
        }

        return match ($this->action) {
            self::ACTION_LOGIN => '/login',
            self::ACTION_LOGOUT => '/logout',
            default => '-',
        };
    }

    public function resolvedDescription(): string
    {
        if (filled($this->description)) {
            return (string) $this->description;
        }

        return match ($this->action) {
            self::ACTION_LOGIN => 'Masuk ke portal ERP',
            self::ACTION_LOGOUT => 'Keluar dari portal ERP',
            default => filled($this->path) ? "Mengakses {$this->path}" : $this->actionLabel(),
        };
    }
}
