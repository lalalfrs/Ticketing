<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function create(Request $request): View
    {
        $selectedService = (string) $request->query('layanan', '');

        $myTickets = Ticket::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('staff.tickets.create', [
            'selectedService' => $selectedService,
            'services' => ServiceCatalogController::availableServices(),
            'myTickets' => $myTickets,
        ]);
    }

    public function store(StoreStaffTicketRequest $request): RedirectResponse
    {
        $ticketCode = $this->generateTicketCode();

        Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_code' => $ticketCode,
            'service_category' => $request->validated('service_category') ?: null,
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
            'progress_note' => 'Menunggu approval kepala staff IT',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        return redirect()
            ->route('staff.tickets.create')
            ->with('status', "Tiket {$ticketCode} berhasil dikirim. Menunggu approval kepala staff IT.");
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
