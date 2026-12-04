<?php

namespace Tests\Feature;

use App\Http\Controllers\Dewan\TicketManagementController;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DewanTicketingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createDewan(): User
    {
        return User::factory()->create([
            'name' => 'Dewan Kepala KSR',
            'username' => 'dewan',
            'email' => 'dewan@ticketing.test',
            'role' => User::ROLE_DEWAN,
        ]);
    }

    public function test_dewan_dashboard_redirects_from_main_dashboard_and_shows_four_features(): void
    {
        $dewan = $this->createDewan();

        $this->actingAs($dewan)
            ->get(route('dashboard'))
            ->assertRedirect(route('dewan.dashboard'));

        $this->actingAs($dewan)
            ->get(route('dewan.dashboard'))
            ->assertOk()
            ->assertSee('Manajemen Tiket')
            ->assertSee('Persetujuan Permintaan')
            ->assertSee('History Tiket')
            ->assertSee('Manajemen Notifikasi');
    }

    public function test_non_dewan_user_cannot_access_dewan_routes(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get(route('dewan.dashboard'))
            ->assertForbidden();
    }

    public function test_manajemen_tiket_handles_three_status_branches(): void
    {
        $dewan = $this->createDewan();
        $requester = User::factory()->create(['role' => User::ROLE_STAFF]);

        $pendingTicket = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-KSR-01',
            'title' => 'Pengajuan Modul Baru',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        $approvedTicket = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-KSR-02',
            'title' => 'Perbaikan Jaringan Kampus',
            'status' => Ticket::STATUS_IN_PROGRESS,
            'dewan_approved_at' => now(),
        ]);

        $rejectedTicket = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-KSR-03',
            'title' => 'Pengadaan Perangkat Tambahan',
            'status' => TicketManagementController::STATUS_REJECTED_KSR,
            'rejection_reason' => 'Anggaran dialihkan ke periode berikutnya.',
        ]);

        $this->actingAs($dewan)
            ->get(route('dewan.tickets.index'))
            ->assertOk()
            ->assertSee('TKT-KSR-01')
            ->assertSee('TKT-KSR-02')
            ->assertSee('TKT-KSR-03');

        // Belum disetujui -> diarahkan ke Persetujuan Permintaan
        $this->actingAs($dewan)
            ->get(route('dewan.tickets.show', $pendingTicket))
            ->assertRedirect(route('dewan.approvals.index', ['ticket' => $pendingTicket->id]));

        // Sudah disetujui Kepala KSR -> Tiket in progress
        $this->actingAs($dewan)
            ->get(route('dewan.tickets.show', $approvedTicket))
            ->assertOk()
            ->assertSee('Tiket in progress')
            ->assertSee('Perbaikan Jaringan Kampus');

        // Tidak disetujui Kepala KSR -> Lihat tiket yang direject
        $this->actingAs($dewan)
            ->get(route('dewan.tickets.show', $rejectedTicket))
            ->assertRedirect(route('dewan.tickets.rejected', $rejectedTicket));

        $this->actingAs($dewan)
            ->get(route('dewan.tickets.rejected', $rejectedTicket))
            ->assertOk()
            ->assertSee('Tiket rejected by kepala ksr')
            ->assertSee('Anggaran dialihkan ke periode berikutnya.');
    }

    public function test_persetujuan_permintaan_can_approve_and_reject_tickets(): void
    {
        $dewan = $this->createDewan();
        $requester = User::factory()->create(['role' => User::ROLE_STAFF]);

        $ticketToApprove = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-APP-01',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        $ticketToReject = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-REJ-01',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $ticketToApprove))
            ->assertRedirect(route('dewan.approvals.index'));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticketToApprove->id,
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);
        $this->assertNotNull($ticketToApprove->fresh()->dewan_approved_at);

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.reject', $ticketToReject), [
                'rejection_reason' => 'Belum sesuai prioritas semester ini.',
            ])
            ->assertRedirect(route('dewan.tickets.rejected', $ticketToReject));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticketToReject->id,
            'status' => TicketManagementController::STATUS_REJECTED_KSR,
            'rejection_reason' => 'Belum sesuai prioritas semester ini.',
        ]);
    }

    public function test_history_tiket_shows_all_tickets_and_detail_page(): void
    {
        $dewan = $this->createDewan();
        $ticket = Ticket::factory()->create([
            'ticket_code' => 'TKT-HIS-01',
            'title' => 'Integrasi Presensi QR',
            'status' => Ticket::STATUS_SELESAI,
        ]);

        $this->actingAs($dewan)
            ->get(route('dewan.history.index'))
            ->assertOk()
            ->assertSee('TKT-HIS-01')
            ->assertSee('Integrasi Presensi QR');

        $this->actingAs($dewan)
            ->get(route('dewan.history.show', $ticket))
            ->assertOk()
            ->assertSee('TKT-HIS-01')
            ->assertSee('Integrasi Presensi QR');
    }

    public function test_manajemen_notifikasi_lists_shows_detail_and_deletes(): void
    {
        $dewan = $this->createDewan();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $ticket = Ticket::factory()->create(['ticket_code' => 'TKT-NTF-01']);

        $notification = TicketNotification::factory()->create([
            'ticket_id' => $ticket->id,
            'sent_by' => $admin->id,
            'message' => 'Mohon persetujuan Kepala KSR untuk tiket TKT-NTF-01.',
            'sent_at' => now(),
        ]);

        $this->actingAs($dewan)
            ->get(route('dewan.notifications.index'))
            ->assertOk()
            ->assertSee('Mohon persetujuan Kepala KSR untuk tiket TKT-NTF-01.');

        $this->actingAs($dewan)
            ->get(route('dewan.notifications.show', $notification))
            ->assertOk()
            ->assertSee('TKT-NTF-01')
            ->assertSee('Mohon persetujuan Kepala KSR untuk tiket TKT-NTF-01.');

        $this->actingAs($dewan)
            ->delete(route('dewan.notifications.destroy', $notification))
            ->assertRedirect(route('dewan.notifications.index'));

        $this->assertDatabaseMissing('ticket_notifications', [
            'id' => $notification->id,
        ]);
    }
}
