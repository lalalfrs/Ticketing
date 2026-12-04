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
    'description',
    'progress_note',
    'estimated_duration',
    'urgency',
    'flexibility',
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

    public const STATUS_PENDING_APPROVAL = 'menunggu_approval';

    public const STATUS_PENDING_KSR = 'menunggu_approval_ksr';

    public const STATUS_REJECTED_IT_HEAD = 'rejected_it_head';

    public const STATUS_BELUM_DIKERJAKAN = 'belum_dikerjakan';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SELESAI = 'selesai';

    public const URGENCY_URGEN = 'urgen';

    public const URGENCY_NON_URGEN = 'non_urgen';

    public const FLEXIBILITY_EASY = 'easy';

    public const FLEXIBILITY_MEDIUM = 'medium';

    public const FLEXIBILITY_FLEKSIBLE = 'fleksible';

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
}
