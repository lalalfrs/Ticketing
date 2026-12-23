<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItHeadTicketingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_it_head_cannot_access_it_head_routes(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);

        $this->actingAs($staff)->get('/it-head/manajemen-tiket')->assertForbidden();
        $this->actingAs($staff)->get('/it-head/monitoring-tiket')->assertForbidden();
        $this->actingAs($staff)->get('/it-head/persetujuan-permintaan')->assertForbidden();
        $this->actingAs($staff)->get('/it-head/pembuatan-tiket')->assertForbidden();
        $this->actingAs($staff)->get('/it-head/notifikasi')->assertForbidden();
    }

    public function test_it_head_sidebar_and_dashboard_display_the_two_main_features(): void
    {
        $itHead = User::factory()->create([
            'name' => 'Head of IT',
            'username' => 'HeadOfIT',
            'role' => User::ROLE_HEAD_OF_IT,
        ]);

        $trackedTicket = Ticket::factory()->create([
            'ticket_code' => 'TKT-0701',
            'title' => 'Pembaruan firewall',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $completedTask = Ticket::factory()->completed()->create([
            'ticket_code' => 'TKT-0702',
            'title' => 'Instalasi switch baru',
        ]);

        $notification = TicketNotification::factory()->create([
            'ticket_id' => $trackedTicket->id,
            'message' => 'Notifikasi dashboard Head of IT.',
        ]);

        $this->actingAs($itHead)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Selamat Datang, Head of IT!')
            ->assertSee('Kepala Staff IT')
            ->assertSee('Manajemen Ticket')
            ->assertSee('Monitoring Ticket')
            ->assertSee('Persetujuan Permintaan')
            ->assertSee('Pembuatan Ticket')
            ->assertSee('Manajemen Notifikasi')
            ->assertSee('Ticket Tracker')
            ->assertSee('History Tugas')
            ->assertSee('Notifikasi')
            ->assertSee('TKT-0701')
            ->assertSee('TKT-0702')
            ->assertSee('Notifikasi dashboard Head of IT.')
            ->assertDontSee('Total Mata Kuliah Diampu');

        $this->actingAs($itHead)
            ->delete("/it-head/notifikasi/{$notification->id}", ['redirect_to' => 'dashboard'])
            ->assertRedirect('/dashboard')
            ->assertSessionHas('status', 'Notifikasi dihapus');

        $this->assertDatabaseMissing('ticket_notifications', ['id' => $notification->id]);
    }

    public function test_it_head_can_approve_to_ksr_or_reject_and_view_rejected_ticket(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $ticketToApprove = Ticket::factory()->create([
            'ticket_code' => 'TKT-0401',
            'title' => 'Pengadaan perangkat jaringan',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $ticketToReject = Ticket::factory()->create([
            'ticket_code' => 'TKT-0402',
            'title' => 'Permintaan tidak lengkap',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $this->actingAs($itHead)
            ->get('/it-head/manajemen-tiket')
            ->assertOk()
            ->assertSee('Tinjau Permintaan')
            ->assertSee(route('it-head.approvals.index'))
            ->assertSee('TKT-0401')
            ->assertSee('TKT-0402');

        // Approve tanpa estimasi, urgensi, & complexity harus gagal validasi.
        $this->actingAs($itHead)
            ->patch("/it-head/manajemen-tiket/{$ticketToApprove->id}/approve")
            ->assertSessionHasErrors(['estimated_duration', 'urgency', 'complexity']);

        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $ticketToApprove->refresh()->status);

        // Approve dengan input selain angka bulat positif harus gagal validasi.
        foreach (['3 hari kerja', 'abc', '0', '-2', '2.5'] as $invalidDuration) {
            $this->actingAs($itHead)
                ->patch("/it-head/manajemen-tiket/{$ticketToApprove->id}/approve", [
                    'estimated_duration' => $invalidDuration,
                    'urgency' => Ticket::URGENCY_NON_URGEN,
                    'complexity' => Ticket::COMPLEXITY_COMPLEX,
                ])
                ->assertSessionHasErrors(['estimated_duration']);
        }

        // Approve dengan angka jumlah hari, urgensi, & complexity -> otomatis tersimpan "<angka> hari" dan lanjut ke Kepala KSR.
        $this->actingAs($itHead)
            ->patch("/it-head/manajemen-tiket/{$ticketToApprove->id}/approve", [
                'estimated_duration' => 3,
                'urgency' => Ticket::URGENCY_NON_URGEN,
                'complexity' => Ticket::COMPLEXITY_COMPLEX,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/it-head/manajemen-tiket?filter=disetujui');

        $ticketToApprove->refresh();
        $this->assertSame(Ticket::STATUS_PENDING_KSR, $ticketToApprove->status);
        $this->assertSame('3 hari', $ticketToApprove->estimated_duration);
        $this->assertSame(Ticket::URGENCY_NON_URGEN, $ticketToApprove->urgency);
        $this->assertSame('Non Urgen', $ticketToApprove->urgencyLabel());
        $this->assertSame(Ticket::COMPLEXITY_COMPLEX, $ticketToApprove->complexity);
        $this->assertSame('Complex', $ticketToApprove->complexityLabel());

        $this->actingAs($itHead)
            ->get('/it-head/manajemen-tiket?filter=disetujui')
            ->assertOk()
            ->assertSee('TKT-0401')
            ->assertSee('Diteruskan ke Persetujuan Kepala KSR');

        // Reject -> Tiket rejected by kepala staff IT -> Lihat tiket yang direject.
        $this->actingAs($itHead)
            ->patch("/it-head/manajemen-tiket/{$ticketToReject->id}/reject", [
                'rejection_reason' => 'Lampiran spesifikasi belum dicantumkan.',
            ])
            ->assertRedirect("/it-head/manajemen-tiket/{$ticketToReject->id}/rejected");

        $ticketToReject->refresh();
        $this->assertSame(Ticket::STATUS_REJECTED_IT_HEAD, $ticketToReject->status);
        $this->assertSame('Lampiran spesifikasi belum dicantumkan.', $ticketToReject->rejection_reason);

        $this->actingAs($itHead)
            ->get("/it-head/manajemen-tiket/{$ticketToReject->id}/rejected")
            ->assertOk()
            ->assertSee('Ticket Ditolak: TKT-0402')
            ->assertSee('Lampiran spesifikasi belum dicantumkan.');
    }

    public function test_it_head_can_monitor_approved_tasks_by_label_and_view_task_detail(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $notStarted = Ticket::factory()->create([
            'ticket_code' => 'TKT-0501',
            'title' => 'Tugas belum dikerjakan',
            'status' => Ticket::STATUS_BELUM_DIKERJAKAN,
            'dewan_approved_at' => now(),
        ]);

        $inProgress = Ticket::factory()->create([
            'ticket_code' => 'TKT-0502',
            'title' => 'Tugas sedang dikerjakan',
            'status' => Ticket::STATUS_IN_PROGRESS,
            'dewan_approved_at' => now(),
        ]);

        $completed = Ticket::factory()->completed()->create([
            'ticket_code' => 'TKT-0503',
            'title' => 'Tugas sudah dikerjakan',
            'dewan_approved_at' => now(),
        ]);

        $this->actingAs($itHead)
            ->get('/it-head/monitoring-tiket')
            ->assertOk()
            ->assertSee('Tinjau Permintaan')
            ->assertSee(route('it-head.approvals.index'))
            ->assertSee('TKT-0501')
            ->assertSee('TKT-0502')
            ->assertSee('TKT-0503');

        $this->actingAs($itHead)
            ->get('/it-head/monitoring-tiket?label=belum_dikerjakan')
            ->assertOk()
            ->assertSee('TKT-0501')
            ->assertDontSee('TKT-0502')
            ->assertDontSee('TKT-0503');

        $this->actingAs($itHead)
            ->get('/it-head/monitoring-tiket?label=sedang_dikerjakan')
            ->assertOk()
            ->assertSee('TKT-0502')
            ->assertDontSee('TKT-0501');

        $this->actingAs($itHead)
            ->get('/it-head/monitoring-tiket?label=sudah_dikerjakan')
            ->assertOk()
            ->assertSee('TKT-0503')
            ->assertDontSee('TKT-0501');

        $this->actingAs($itHead)
            ->get("/it-head/monitoring-tiket/{$inProgress->id}")
            ->assertOk()
            ->assertSee('Detail Tugas TKT-0502')
            ->assertSee('Tugas yang Sedang Dikerjakan');
    }

    public function test_it_head_approval_request_sets_estimation_urgency_complexity_or_rejects(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $ticketApprove = Ticket::factory()->create([
            'ticket_code' => 'TKT-0601',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $ticketReject = Ticket::factory()->create([
            'ticket_code' => 'TKT-0602',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $this->actingAs($itHead)
            ->get('/it-head/persetujuan-permintaan')
            ->assertOk()
            ->assertSee('TKT-0601')
            ->assertSee('TKT-0602')
            ->assertSee('data-duration-stepper="decrement"', false)
            ->assertSee('data-duration-stepper="increment"', false)
            ->assertSee('Kurangi jumlah hari pengerjaan')
            ->assertSee('Tambah jumlah hari pengerjaan')
            ->assertSee('Level Complexity')
            ->assertSee('Complex');

        $this->actingAs($itHead)
            ->patch("/it-head/persetujuan-permintaan/{$ticketApprove->id}/approve", [
                'estimated_duration' => '2',
                'urgency' => Ticket::URGENCY_URGEN,
                'complexity' => Ticket::COMPLEXITY_MEDIUM,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/it-head/persetujuan-permintaan');

        $ticketApprove->refresh();
        $this->assertSame(Ticket::STATUS_PENDING_KSR, $ticketApprove->status);
        $this->assertSame('2 hari', $ticketApprove->estimated_duration);
        $this->assertSame(Ticket::URGENCY_URGEN, $ticketApprove->urgency);
        $this->assertSame(Ticket::COMPLEXITY_MEDIUM, $ticketApprove->complexity);

        $this->actingAs($itHead)
            ->patch("/it-head/persetujuan-permintaan/{$ticketReject->id}/reject", [
                'rejection_reason' => 'Anggaran belum sesuai prioritas kuartal ini.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/it-head/persetujuan-permintaan');

        $ticketReject->refresh();
        $this->assertSame(Ticket::STATUS_REJECTED_IT_HEAD, $ticketReject->status);
        $this->assertSame('Anggaran belum sesuai prioritas kuartal ini.', $ticketReject->rejection_reason);
    }

    public function test_it_head_can_create_ticket_and_view_or_delete_notifications(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $pmb = Application::query()->where('name', 'Sistem Penerimaan Mahasiswa Baru')->firstOrFail();

        $this->actingAs($itHead)
            ->post('/it-head/pembuatan-tiket', [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
                'title' => 'Audit integrasi pendaftaran PMB',
                'application_id' => $pmb->id,
                'description' => 'Pemeriksaan kapasitas penyimpanan dan replikasi database PMB.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/it-head/pembuatan-tiket');

        $ticket = Ticket::query()->where('user_id', $itHead->id)->firstOrFail();
        $this->assertSame('Audit integrasi pendaftaran PMB', $ticket->title);
        $this->assertSame($pmb->id, $ticket->application_id);
        $this->assertSame('Sistem Penerimaan Mahasiswa Baru', $ticket->application_name);
        $this->assertSame(Ticket::STATUS_PENDING_KSR, $ticket->status);
        $this->assertNotNull($ticket->it_head_decided_at);

        $notification = TicketNotification::factory()->create([
            'ticket_id' => $ticket->id,
            'message' => 'Notifikasi tindak lanjut audit server.',
        ]);

        $this->actingAs($itHead)
            ->get('/it-head/notifikasi')
            ->assertOk()
            ->assertSee('Notifikasi tindak lanjut audit server.')
            ->assertSee('Detail Notifikasi')
            ->assertSee('Hapus Notifikasi');

        $this->actingAs($itHead)
            ->get("/it-head/notifikasi/{$notification->id}")
            ->assertOk()
            ->assertSee('Detail Notifikasi')
            ->assertSee('Notifikasi tindak lanjut audit server.');

        $this->actingAs($itHead)
            ->delete("/it-head/notifikasi/{$notification->id}")
            ->assertRedirect('/it-head/notifikasi')
            ->assertSessionHas('status', 'Notifikasi dihapus');

        $this->assertDatabaseMissing('ticket_notifications', ['id' => $notification->id]);
    }
}
