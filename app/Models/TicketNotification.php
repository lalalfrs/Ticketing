<?php

namespace App\Models;

use Database\Factories\TicketNotificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['ticket_id', 'sent_by', 'recipient_id', 'message', 'sent_at'])]
class TicketNotification extends Model
{
    /** @use HasFactory<TicketNotificationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForUser(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->whereNull('recipient_id');
        }

        return $query->where(function (Builder $builder) use ($user): void {
            $builder->whereNull('recipient_id')
                ->orWhere('recipient_id', $user->id);
        });
    }

    public static function notifyRequester(
        Ticket $ticket,
        ?User $actor,
        string $message,
        ?Carbon $sentAt = null,
    ): ?self {
        if (! $ticket->user_id) {
            return null;
        }

        return self::create([
            'ticket_id' => $ticket->id,
            'sent_by' => $actor?->id,
            'recipient_id' => $ticket->user_id,
            'message' => $message,
            'sent_at' => $sentAt ?? now(),
        ]);
    }
}
