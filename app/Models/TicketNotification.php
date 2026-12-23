<?php

namespace App\Models;

use Database\Factories\TicketNotificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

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
     * @return BelongsToMany<User, $this>
     */
    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ticket_notification_reads')
            ->withPivot('read_at');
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

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeUnreadFor(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereDoesntHave('readers', function (Builder $builder) use ($user): void {
            $builder->where('users.id', $user->id);
        });
    }

    public function isAccessibleBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $this->recipient_id === null || $this->recipient_id === $user->id;
    }

    public function markAsReadFor(?User $user): void
    {
        if (! $user) {
            return;
        }

        try {
            DB::table('ticket_notification_reads')->insertOrIgnore([
                'ticket_notification_id' => $this->id,
                'user_id' => $user->id,
                'read_at' => now(),
            ]);
        } catch (Throwable $exception) {
            Log::warning('Notification read state could not be saved.', [
                'notification_id' => $this->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * @return list<int>
     */
    public static function unreadIdsFor(?User $user): array
    {
        if (! $user) {
            return [];
        }

        try {
            return self::query()
                ->forUser($user)
                ->unreadFor($user)
                ->pluck('id')
                ->map(static fn (mixed $id): int => (int) $id)
                ->all();
        } catch (Throwable $exception) {
            Log::warning('Unread notifications lookup skipped due to database issue.', [
                'error' => $exception->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Marks all currently unread notifications for the given user as read and returns the IDs that were unread.
     *
     * @return list<int>
     */
    public static function markAllAsReadFor(?User $user): array
    {
        if (! $user) {
            return [];
        }

        $unreadIds = self::unreadIdsFor($user);

        if ($unreadIds === []) {
            return [];
        }

        $readAt = now();
        $rows = array_map(
            static fn (int $notificationId): array => [
                'ticket_notification_id' => $notificationId,
                'user_id' => $user->id,
                'read_at' => $readAt,
            ],
            $unreadIds,
        );

        try {
            DB::table('ticket_notification_reads')->insertOrIgnore($rows);
        } catch (Throwable $exception) {
            Log::warning('Bulk notification read update skipped due to database issue.', [
                'error' => $exception->getMessage(),
            ]);
        }

        return $unreadIds;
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

    /**
     * @param  iterable<int, User>  $recipients
     * @param  list<int>  $excludeUserIds
     * @return Collection<int, self>
     */
    public static function notifyUsers(
        Ticket $ticket,
        ?User $actor,
        iterable $recipients,
        string $message,
        ?Carbon $sentAt = null,
        array $excludeUserIds = [],
    ): Collection {
        $timestamp = $sentAt ?? now();
        $excluded = array_fill_keys($excludeUserIds, true);
        $created = new Collection;

        foreach ($recipients as $recipient) {
            $recipientId = (int) $recipient->id;

            if ($recipientId <= 0 || isset($excluded[$recipientId])) {
                continue;
            }

            $excluded[$recipientId] = true;

            $created->push(self::create([
                'ticket_id' => $ticket->id,
                'sent_by' => $actor?->id,
                'recipient_id' => $recipientId,
                'message' => $message,
                'sent_at' => $timestamp,
            ]));
        }

        return $created;
    }

    /**
     * @return Collection<int, self>
     */
    public static function notifySubmittedToItHead(
        Ticket $ticket,
        User $requester,
        ?Carbon $sentAt = null,
    ): Collection {
        $timestamp = $sentAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');

        return self::notifyUsers(
            $ticket,
            $requester,
            User::query()->headOfIt()->get(),
            "Pengajuan ticket baru {$ticket->ticket_code} ({$ticket->title}) oleh {$requester->name} pada {$timeLabel} menunggu persetujuan Kepala Staff IT.",
            $timestamp,
            [(int) $requester->id],
        );
    }

    /**
     * @return Collection<int, self>
     */
    public static function notifySubmittedToDewan(
        Ticket $ticket,
        User $submitter,
        ?Carbon $sentAt = null,
    ): Collection {
        $timestamp = $sentAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');

        return self::notifyUsers(
            $ticket,
            $submitter,
            User::query()->dewan()->get(),
            "Pengajuan ticket baru {$ticket->ticket_code} ({$ticket->title}) oleh {$submitter->name} pada {$timeLabel} menunggu persetujuan Kepala KSR.",
            $timestamp,
            [(int) $submitter->id],
        );
    }

    public static function notifyItHeadApproved(
        Ticket $ticket,
        User $itHead,
        ?Carbon $decidedAt = null,
    ): void {
        $timestamp = $decidedAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');
        $ticket->loadMissing('user');
        $requesterName = $ticket->user?->name ?? 'Pemohon';
        $commentSuffix = filled($ticket->it_head_approval_comment)
            ? " Catatan: {$ticket->it_head_approval_comment}"
            : '';

        if ($ticket->user_id && (int) $ticket->user_id !== (int) $itHead->id) {
            self::notifyRequester(
                $ticket,
                $itHead,
                "Ticket {$ticket->ticket_code} ({$ticket->title}) diterima oleh Kepala Staff IT pada {$timeLabel} dan diteruskan ke Kepala KSR. Estimasi: {$ticket->estimated_duration}, Urgensi: {$ticket->urgencyLabel()}, Complexity: {$ticket->complexityLabel()}.{$commentSuffix}",
                $timestamp,
            );
        }

        $excluded = array_values(array_filter([
            (int) $itHead->id,
            $ticket->user_id ? (int) $ticket->user_id : null,
        ]));

        self::notifyUsers(
            $ticket,
            $itHead,
            User::query()->dewan()->get(),
            "Pengajuan ticket {$ticket->ticket_code} ({$ticket->title}) dari {$requesterName} telah disetujui Kepala Staff IT pada {$timeLabel} dan menunggu persetujuan Kepala KSR. Estimasi: {$ticket->estimated_duration}, Urgensi: {$ticket->urgencyLabel()}, Complexity: {$ticket->complexityLabel()}.{$commentSuffix}",
            $timestamp,
            $excluded,
        );
    }

    public static function notifyItHeadRejected(
        Ticket $ticket,
        User $itHead,
        string $reason,
        ?Carbon $decidedAt = null,
    ): void {
        $timestamp = $decidedAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');

        if ($ticket->user_id && (int) $ticket->user_id !== (int) $itHead->id) {
            self::notifyRequester(
                $ticket,
                $itHead,
                "Ticket {$ticket->ticket_code} ({$ticket->title}) ditolak oleh Kepala Staff IT pada {$timeLabel}. Alasan: {$reason}",
                $timestamp,
            );
        }
    }

    public static function notifyDewanApproved(
        Ticket $ticket,
        User $dewan,
        ?Carbon $decidedAt = null,
    ): void {
        $timestamp = $decidedAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');
        $commentSuffix = filled($ticket->dewan_approval_comment)
            ? " Catatan: {$ticket->dewan_approval_comment}"
            : '';

        if ($ticket->user_id && (int) $ticket->user_id !== (int) $dewan->id) {
            self::notifyRequester(
                $ticket,
                $dewan,
                "Ticket {$ticket->ticket_code} ({$ticket->title}) diterima oleh Kepala KSR pada {$timeLabel}. Status ticket kini sedang dikerjakan (In Progress).{$commentSuffix}",
                $timestamp,
            );
        }

        $excluded = array_values(array_filter([
            (int) $dewan->id,
            $ticket->user_id ? (int) $ticket->user_id : null,
        ]));

        self::notifyUsers(
            $ticket,
            $dewan,
            User::query()->headOfIt()->get(),
            "Ticket {$ticket->ticket_code} ({$ticket->title}) diterima oleh Kepala KSR pada {$timeLabel}. Status ticket kini sedang dikerjakan (In Progress).{$commentSuffix}",
            $timestamp,
            $excluded,
        );

        self::notifyUsers(
            $ticket,
            $dewan,
            User::query()->admins()->get(),
            "Ticket {$ticket->ticket_code} ({$ticket->title}) telah disetujui oleh Kepala KSR pada {$timeLabel} dan siap dikerjakan (In Progress).{$commentSuffix}",
            $timestamp,
            $excluded,
        );
    }

    public static function notifyDewanRejected(
        Ticket $ticket,
        User $dewan,
        string $reason,
        ?Carbon $decidedAt = null,
    ): void {
        $timestamp = $decidedAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');

        if ($ticket->user_id && (int) $ticket->user_id !== (int) $dewan->id) {
            self::notifyRequester(
                $ticket,
                $dewan,
                "Ticket {$ticket->ticket_code} ({$ticket->title}) ditolak oleh Kepala KSR pada {$timeLabel}. Alasan: {$reason}",
                $timestamp,
            );
        }

        $excluded = array_values(array_filter([
            (int) $dewan->id,
            $ticket->user_id ? (int) $ticket->user_id : null,
        ]));

        self::notifyUsers(
            $ticket,
            $dewan,
            User::query()->headOfIt()->get(),
            "Ticket {$ticket->ticket_code} ({$ticket->title}) ditolak oleh Kepala KSR pada {$timeLabel}. Alasan: {$reason}",
            $timestamp,
            $excluded,
        );
    }

    public static function notifyProgressUpdated(
        Ticket $ticket,
        User $actor,
        string $progressNote,
        ?Carbon $updatedAt = null,
    ): void {
        $timestamp = $updatedAt ?? now();
        $ticket->loadMissing('user');
        $recipients = User::query()->headOfIt()->get();

        if ($ticket->user) {
            $recipients->push($ticket->user);
        }

        self::notifyUsers(
            $ticket,
            $actor,
            $recipients,
            "Progres ticket {$ticket->ticket_code} ({$ticket->title}) diperbarui oleh {$actor->name}: {$progressNote}",
            $timestamp,
            [(int) $actor->id],
        );
    }

    public static function notifyCompleted(
        Ticket $ticket,
        User $actor,
        string $completionComment,
        ?Carbon $completedAt = null,
    ): void {
        $timestamp = $completedAt ?? now();
        $timeLabel = $timestamp->locale('id')->translatedFormat('d F Y, H:i');
        $ticket->loadMissing('user');

        $recipients = User::query()->headOfIt()->get()
            ->merge(User::query()->dewan()->get())
            ->merge(User::query()->admins()->get());

        if ($ticket->user) {
            $recipients->push($ticket->user);
        }

        self::notifyUsers(
            $ticket,
            $actor,
            $recipients,
            "Ticket {$ticket->ticket_code} ({$ticket->title}) ditandai Selesai oleh {$actor->name} pada {$timeLabel}. Catatan: {$completionComment}",
            $timestamp,
            [(int) $actor->id],
        );
    }
}
