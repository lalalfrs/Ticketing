<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteTicketRequest;
use App\Http\Requests\StoreItHeadTicketRequest;
use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketCreationController extends Controller
{
    public function create(Request $request): View
    {
        $myTickets = Ticket::query()
            ->with('application:id,name')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(10)
            ->get();

        $applications = Application::query()
            ->orderBy('id')
            ->get(['id', 'name', 'description']);

        return view('it-head.tickets.create', [
            'categories' => Ticket::CATEGORIES,
            'applications' => $applications,
            'myTickets' => $myTickets,
        ]);
    }

    public function store(StoreItHeadTicketRequest $request): RedirectResponse
    {
        $ticketCode = $this->generateTicketCode();
        $targetApplication = $request->resolvedApplicationAttributes();

        $submittedAt = now();

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_code' => $ticketCode,
            'service_category' => $request->validated('service_category'),
            'title' => $request->validated('title'),
            'application_id' => $targetApplication['application_id'],
            'application_name' => $targetApplication['application_name'],
            'description' => $request->validated('description'),
            'progress_note' => 'Sedang diajukan kepada Kepala KSR',
            'it_head_decided_at' => $submittedAt,
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        TicketNotification::notifySubmittedToDewan($ticket, $request->user(), $submittedAt);

        return redirect()
            ->route('it-head.tickets.create')
            ->with('status', "Ticket {$ticketCode} berhasil dikirim. Status: Sedang diajukan kepada Kepala KSR.");
    }

    public function complete(CompleteTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat menandai selesai ticket yang Anda ajukan sendiri.');
        }

        if ($ticket->isCompleted()) {
            return redirect()
                ->route('it-head.tickets.create')
                ->with('status', "Ticket {$ticket->ticket_code} sudah berstatus Selesai.");
        }

        if (! $ticket->isInProgress()) {
            return redirect()
                ->route('it-head.tickets.create')
                ->with('status', "Ticket {$ticket->ticket_code} belum dapat ditandai selesai sebelum berstatus In Progress.");
        }

        $completedAt = now();
        $completionComment = (string) $request->validated('completion_comment');

        $ticket->update([
            'status' => Ticket::STATUS_SELESAI,
            'completion_comment' => $completionComment,
            'completed_at' => $completedAt,
        ]);

        TicketNotification::notifyCompleted($ticket, $request->user(), $completionComment, $completedAt);

        return redirect()
            ->route('it-head.tickets.create')
            ->with('status', "Ticket {$ticket->ticket_code} berhasil ditandai Selesai.");
    }

    private function generateTicketCode(): string
    {
        $nextNumber = ((int) Ticket::query()->max('id')) + 1;

        do {
            $code = 'TKT-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Ticket::query()->where('ticket_code', $code)->exists());

        return $code;
    }
}
