<?php

namespace App\Models;

use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'ticket_code',
    'service_category',
    'title',
    'application_id',
    'application_name',
    'description',
    'progress_note',
    'completion_comment',
    'estimated_duration',
    'urgency',
    'complexity',
    'it_head_approval_comment',
    'dewan_approval_comment',
    'rejection_reason',
    'it_head_decided_at',
    'dewan_approved_at',
    'status',
    'completed_at',
])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    public const CATEGORY_PENAMBAHAN_FITUR = 'Penambahan Fitur Aplikasi/Sistem';

    public const CATEGORY_PENAMBAHAN_APLIKASI = 'Penambahan Aplikasi/Sistem Baru';

    /** @var list<string> */
    public const CATEGORIES = [
        self::CATEGORY_PENAMBAHAN_FITUR,
        self::CATEGORY_PENAMBAHAN_APLIKASI,
    ];

    public const NEW_SYSTEM_APPLICATION_VALUE = 'new_system';

    public const NEW_SYSTEM_APPLICATION_NAME = 'Pengajuan Sistem/Website Baru';

    public const STATUS_PENDING_APPROVAL = 'menunggu_approval';

    public const STATUS_PENDING_KSR = 'menunggu_approval_ksr';

    public const STATUS_REJECTED_IT_HEAD = 'rejected_it_head';

    public const STATUS_BELUM_DIKERJAKAN = 'belum_dikerjakan';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SELESAI = 'selesai';

    public const URGENCY_URGEN = 'urgen';

    public const URGENCY_NON_URGEN = 'non_urgen';

    public const COMPLEXITY_EASY = 'easy';

    public const COMPLEXITY_MEDIUM = 'medium';

    public const COMPLEXITY_COMPLEX = 'complex';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'it_head_decided_at' => 'datetime',
            'dewan_approved_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function resolvedApplicationName(): ?string
    {
        $name = $this->application?->name ?? $this->application_name;

        return $name !== null && $name !== '' ? $name : null;
    }

    public function isPendingApproval(): bool
    {
        return $this->status === self::STATUS_PENDING_APPROVAL;
    }

    public function isApprovedByItHead(): bool
    {
        return $this->status === self::STATUS_PENDING_KSR;
    }

    public function isRejectedByItHead(): bool
    {
        return $this->status === self::STATUS_REJECTED_IT_HEAD;
    }

    public function isNotStarted(): bool
    {
        return $this->status === self::STATUS_BELUM_DIKERJAKAN;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function urgencyLabel(): ?string
    {
        if ($this->urgency === null || $this->urgency === '') {
            return null;
        }

        return match ($this->urgency) {
            self::URGENCY_URGEN => 'Urgen',
            self::URGENCY_NON_URGEN => 'Non Urgen',
            default => ucwords(str_replace('_', ' ', $this->urgency)),
        };
    }

    public function complexityLabel(): ?string
    {
        if ($this->complexity === null || $this->complexity === '') {
            return null;
        }

        return match ($this->complexity) {
            self::COMPLEXITY_EASY => 'Easy',
            self::COMPLEXITY_MEDIUM => 'Medium',
            self::COMPLEXITY_COMPLEX => 'Complex',
            default => ucwords(str_replace('_', ' ', $this->complexity)),
        };
    }

    public function workStatusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_APPROVAL => 'Sedang Diajukan kepada Kepala Staff IT',
            self::STATUS_PENDING_KSR => 'Sedang Diajukan kepada Kepala KSR',
            self::STATUS_REJECTED_IT_HEAD => 'Ditolak Kepala Staff IT',
            'rejected_ksr' => 'Ditolak Kepala KSR',
            self::STATUS_BELUM_DIKERJAKAN => 'Belum Dikerjakan',
            self::STATUS_IN_PROGRESS => 'Sedang Dikerjakan (In Progress)',
            self::STATUS_SELESAI => 'Selesai Dikerjakan',
            default => ucwords(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function workStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SELESAI => 'border-emerald-600/50 bg-emerald-50 text-emerald-900 dark:border-emerald-500/60 dark:bg-emerald-950/60 dark:text-emerald-200',
            self::STATUS_IN_PROGRESS => 'border-amber-600/50 bg-amber-50 text-amber-900 dark:border-amber-500/60 dark:bg-amber-950/60 dark:text-amber-200',
            self::STATUS_PENDING_KSR => 'border-indigo-600/50 bg-indigo-50 text-indigo-900 dark:border-indigo-400/60 dark:bg-indigo-950/60 dark:text-indigo-200',
            self::STATUS_PENDING_APPROVAL => 'border-sky-600/50 bg-sky-50 text-sky-900 dark:border-sky-400/60 dark:bg-sky-950/60 dark:text-sky-200',
            self::STATUS_REJECTED_IT_HEAD, 'rejected_ksr' => 'border-rose-600/50 bg-rose-50 text-rose-900 dark:border-rose-500/60 dark:bg-rose-950/60 dark:text-rose-200',
            default => 'border-slate-400 bg-slate-100 text-slate-800 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100',
        };
    }

    /**
     * @return array{percent: int, step: string, barClass: string, dotClass: string, filterGroup: string}
     */
    public function workflowStage(): array
    {
        return match ($this->status) {
            self::STATUS_PENDING_APPROVAL => [
                'percent' => 25,
                'step' => 'Tahap 1/4',
                'barClass' => 'bg-sky-600 dark:bg-sky-400',
                'dotClass' => 'bg-sky-500',
                'filterGroup' => 'pending',
            ],
            self::STATUS_PENDING_KSR => [
                'percent' => 50,
                'step' => 'Tahap 2/4',
                'barClass' => 'bg-mnc-blue dark:bg-sky-400',
                'dotClass' => 'bg-mnc-blue dark:bg-sky-400',
                'filterGroup' => 'pending',
            ],
            self::STATUS_BELUM_DIKERJAKAN => [
                'percent' => 50,
                'step' => 'Tahap 2/4',
                'barClass' => 'bg-amber-600 dark:bg-amber-400',
                'dotClass' => 'bg-amber-500',
                'filterGroup' => 'in_progress',
            ],
            self::STATUS_IN_PROGRESS => [
                'percent' => 75,
                'step' => 'Tahap 3/4',
                'barClass' => 'bg-amber-600 dark:bg-amber-400',
                'dotClass' => 'bg-amber-500',
                'filterGroup' => 'in_progress',
            ],
            self::STATUS_SELESAI => [
                'percent' => 100,
                'step' => 'Tahap 4/4',
                'barClass' => 'bg-emerald-600 dark:bg-emerald-400',
                'dotClass' => 'bg-emerald-500',
                'filterGroup' => 'completed',
            ],
            self::STATUS_REJECTED_IT_HEAD, 'rejected_ksr' => [
                'percent' => 100,
                'step' => 'Ditolak',
                'barClass' => 'bg-rose-600 dark:bg-rose-400',
                'dotClass' => 'bg-rose-500',
                'filterGroup' => 'rejected',
            ],
            default => [
                'percent' => 25,
                'step' => 'Aktif',
                'barClass' => 'bg-slate-500 dark:bg-slate-400',
                'dotClass' => 'bg-slate-500',
                'filterGroup' => 'pending',
            ],
        };
    }
}
