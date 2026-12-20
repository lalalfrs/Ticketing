<?php

namespace Tests\Feature;

use App\Http\Controllers\Dewan\TicketManagementController;
use App\Models\Application;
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
            ->assertSee('Manajemen Ticket')
            ->assertSee('Persetujuan Permintaan')
            ->assertSee('History Ticket')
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

        // Sudah disetujui Kepala KSR -> Ticket in progress
        $this->actingAs($dewan)
            ->get(route('dewan.tickets.show', $approvedTicket))
            ->assertOk()
            ->assertSee('Ticket in progress')
            ->assertSee('Perbaikan Jaringan Kampus');

        // Tidak disetujui Kepala KSR -> Lihat ticket yang ditolak
        $this->actingAs($dewan)
            ->get(route('dewan.tickets.show', $rejectedTicket))
            ->assertRedirect(route('dewan.tickets.rejected', $rejectedTicket));

        $this->actingAs($dewan)
            ->get(route('dewan.tickets.rejected', $rejectedTicket))
            ->assertOk()
            ->assertSee('Ticket rejected by Kepala KSR')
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

    public function test_dewan_cannot_approve_or_reject_ticket_before_it_head_approval(): void
    {
        $dewan = $this->createDewan();
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $pendingItHeadTicket = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-WAIT-IT',
            'title' => 'Menunggu Kepala IT',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $this->actingAs($dewan)
            ->get(route('dewan.approvals.index'))
            ->assertOk()
            ->assertDontSee('TKT-WAIT-IT');

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $pendingItHeadTicket))
            ->assertRedirect(route('dewan.approvals.index'));

        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $pendingItHeadTicket->refresh()->status);
        $this->assertNull($pendingItHeadTicket->dewan_approved_at);

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.reject', $pendingItHeadTicket), [
                'rejection_reason' => 'Percobaan mendahului Kepala IT',
            ])
            ->assertRedirect(route('dewan.approvals.index'));

        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $pendingItHeadTicket->refresh()->status);
    }

    public function test_ticket_created_by_it_head_goes_directly_to_dewan_approval(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = $this->createDewan();

        $website = Application::query()->where('name', 'Sistem MNCU Press')->firstOrFail();

        $this->actingAs($itHead)
            ->post(route('it-head.tickets.store'), [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_APLIKASI,
                'title' => 'Upgrade router core gedung utama',
                'application_id' => $website->id,
                'description' => 'Penggantian router core untuk stabilitas jaringan.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('it-head.tickets.create'));

        $ticket = Ticket::query()->where('user_id', $itHead->id)->firstOrFail();
        $this->assertSame(Ticket::STATUS_PENDING_KSR, $ticket->status);

        $this->actingAs($dewan)
            ->get(route('dewan.approvals.index'))
            ->assertOk()
            ->assertSee($ticket->ticket_code)
            ->assertSee('Upgrade router core gedung utama');
    }

    public function test_ticket_requester_receives_separate_personal_notifications_for_it_head_and_ksr_decisions(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = $this->createDewan();
        $requesterA = User::factory()->create(['username' => 'staff_a', 'role' => User::ROLE_STAFF]);
        $requesterB = User::factory()->create(['username' => 'staff_b', 'role' => User::ROLE_STAFF]);

        $approvedTicket = Ticket::factory()->create([
            'user_id' => $requesterA->id,
            'ticket_code' => 'TKT-NTF-101',
            'title' => 'Pengajuan akses VPN',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $rejectedTicket = Ticket::factory()->create([
            'user_id' => $requesterB->id,
            'ticket_code' => 'TKT-NTF-102',
            'title' => 'Permintaan lisensi berbayar',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        // 1. Kepala Staff IT menyetujui ticket A -> notifikasi #1 untuk requester A.
        $this->actingAs($itHead)
            ->patch(route('it-head.approvals.approve', $approvedTicket), [
                'estimated_duration' => '1 hari kerja',
                'urgency' => Ticket::URGENCY_URGEN,
                'complexity' => Ticket::COMPLEXITY_EASY,
            ])
            ->assertRedirect(route('it-head.approvals.index'));

        $approvedTicket->refresh();
        $this->assertDatabaseHas('ticket_notifications', [
            'ticket_id' => $approvedTicket->id,
            'recipient_id' => $requesterA->id,
            'sent_by' => $itHead->id,
        ]);

        // 2. Kepala KSR menyetujui ticket A -> notifikasi #2 terpisah untuk requester A.
        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $approvedTicket))
            ->assertRedirect(route('dewan.approvals.index'));

        $this->assertSame(
            2,
            TicketNotification::query()
                ->where('ticket_id', $approvedTicket->id)
                ->where('recipient_id', $requesterA->id)
                ->count()
        );

        // 3. Kepala KSR menolak ticket B -> notifikasi penolakan hanya untuk requester B.
        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.reject', $rejectedTicket), [
                'rejection_reason' => 'Gunakan alternatif open source terlebih dahulu.',
            ])
            ->assertRedirect(route('dewan.tickets.rejected', $rejectedTicket));

        $this->actingAs($requesterA)
            ->get('/staff/notifikasi')
            ->assertOk()
            ->assertSee('diterima oleh Kepala Staff IT')
            ->assertSee('diterima oleh Kepala KSR')
            ->assertDontSee('TKT-NTF-102');

        $this->actingAs($requesterB)
            ->get('/staff/notifikasi')
            ->assertOk()
            ->assertSee('ditolak oleh Kepala KSR')
            ->assertSee('Gunakan alternatif open source terlebih dahulu.')
            ->assertDontSee('TKT-NTF-101');
    }
}
