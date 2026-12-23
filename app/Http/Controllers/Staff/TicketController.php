<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteTicketRequest;
use App\Http\Requests\StoreStaffTicketRequest;
use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function create(Request $request): View
    {
        $requestedCategory = (string) $request->query('kategori', $request->query('layanan', ''));
        $selectedCategory = in_array($requestedCategory, Ticket::CATEGORIES, true) ? $requestedCategory : '';

        $myTickets = Ticket::query()
            ->with('application:id,name')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(10)
            ->get();

        $applications = Application::query()
            ->orderBy('id')
            ->get(['id', 'name', 'description']);

        return view('staff.tickets.create', [
            'selectedCategory' => $selectedCategory,
            'categories' => Ticket::CATEGORIES,
            'applications' => $applications,
            'myTickets' => $myTickets,
        ]);
    }

    public function store(StoreStaffTicketRequest $request): RedirectResponse
    {
        $ticketCode = $this->generateTicketCode();
        $targetApplication = $request->resolvedApplicationAttributes();

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_code' => $ticketCode,
            'service_category' => $request->validated('service_category'),
            'title' => $request->validated('title'),
            'application_id' => $targetApplication['application_id'],
            'application_name' => $targetApplication['application_name'],
            'description' => $request->validated('description'),
            'progress_note' => 'Sedang diajukan kepada Kepala Staff IT',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        TicketNotification::notifySubmittedToItHead($ticket, $request->user());

        return redirect()
            ->route('staff.tickets.create')
            ->with('status', "Ticket {$ticketCode} berhasil dikirim. Status: Sedang diajukan kepada Kepala Staff IT.");
    }

    public function show(Request $request, Ticket $ticket): View
    {
        if ($ticket->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat melihat detail ticket yang Anda ajukan sendiri.');
        }

        $ticket->load(['user', 'application']);

        return view('staff.tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    public function complete(CompleteTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat menandai selesai ticket yang Anda ajukan sendiri.');
        }

        $redirectRoute = match ($request->input('redirect_to')) {
            'show' => route('staff.tickets.show', $ticket),
            'history' => route('staff.tickets.history'),
            default => route('staff.tickets.create'),
        };

        if ($ticket->isCompleted()) {
            return redirect()
                ->to($redirectRoute)
                ->with('status', "Ticket {$ticket->ticket_code} sudah berstatus Selesai.");
        }

        if (! $ticket->isInProgress()) {
            return redirect()
                ->to($redirectRoute)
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
            ->to($redirectRoute)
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
