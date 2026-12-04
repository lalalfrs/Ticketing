<?php

namespace App\Http\Controllers\ItHead;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Staff\ServiceCatalogController;
use App\Http\Requests\StoreItHeadTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketCreationController extends Controller
{
    public function create(Request $request): View
    {
        $myTickets = Ticket::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('it-head.tickets.create', [
            'services' => ServiceCatalogController::availableServices(),
            'myTickets' => $myTickets,
        ]);
    }

    public function store(StoreItHeadTicketRequest $request): RedirectResponse
    {
        $ticketCode = $this->generateTicketCode();

        Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_code' => $ticketCode,
            'service_category' => $request->validated('service_category') ?: null,
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'progress_note' => 'Tiket diajukan oleh Kepala Staff IT',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        return redirect()
            ->route('it-head.tickets.create')
            ->with('status', "Tiket {$ticketCode} berhasil disubmit.");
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
