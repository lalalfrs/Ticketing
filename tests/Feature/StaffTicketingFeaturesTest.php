<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffTicketingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_staff_cannot_access_staff_routes(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/staff/membuat-tiket')->assertForbidden();
        $this->actingAs($admin)->get('/staff/history-ticket')->assertForbidden();
        $this->actingAs($admin)->get('/staff/pusat-bantuan')->assertForbidden();
        $this->actingAs($admin)->get('/staff/akun')->assertForbidden();
        $this->actingAs($admin)->get('/staff/notifikasi')->assertForbidden();
    }

    public function test_staff_dashboard_and_sidebar_display_all_five_features(): void
    {
        $staff = User::factory()->create([
            'name' => 'Staff Ticketing',
            'username' => 'staff',
            'role' => User::ROLE_STAFF,
        ]);

        Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-9001',
            'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
            'title' => 'Integrasi data presensi SIA',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Portal ERP')
            ->assertSee('Cari nomor atau subjek ticket...')
            ->assertSee('Buat Ticket Baru')
            ->assertSee('Ticket Aktif &amp; Terbaru', false)
            ->assertSee('TKT-9001')
            ->assertSee('Integrasi data presensi SIA')
            ->assertSee('Membuat Ticket')
            ->assertDontSee('Service Katalog')
            ->assertSee('History Ticket')
            ->assertSee('Pusat Bantuan')
            ->assertSee('Akun')
            ->assertSee('Manajemen Notifikasi')
            ->assertDontSee('Selamat Datang, Staff Ticketing!')
            ->assertDontSee('Menu Portal ERP')
            ->assertDontSee('Ciutkan Menu')
            ->assertDontSee('Total Mata Kuliah Diampu');
    }

    public function test_staff_can_submit_ticket_waiting_for_it_head_approval(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);

        $this->actingAs($staff)->get('/staff/service-katalog')->assertNotFound();

        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $this->actingAs($staff)
            ->post('/staff/membuat-tiket', [
                'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
                'title' => 'Kendala akses jadwal kuliah di SIA',
                'application_id' => $sia->id,
                'description' => 'Halaman jadwal kuliah gagal dimuat saat jam sibuk.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/staff/membuat-tiket');

        $ticket = Ticket::query()->where('user_id', $staff->id)->firstOrFail();

        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $ticket->status);
        $this->assertSame('Sedang diajukan kepada Kepala Staff IT', $ticket->progress_note);
        $this->assertSame(Ticket::CATEGORY_BANTUAN_ERP, $ticket->service_category);
        $this->assertSame($sia->id, $ticket->application_id);
        $this->assertSame('Sistem Informasi Akademik', $ticket->application_name);

        $this->actingAs($staff)
            ->get('/staff/membuat-tiket')
            ->assertOk()
            ->assertSee('Kendala akses jadwal kuliah di SIA')
            ->assertSee('Bantuan ERP')
            ->assertSee('Aplikasi: Sistem Informasi Akademik')
            ->assertSee('Sedang Diajukan kepada Kepala Staff IT');
    }

    public function test_staff_history_ticket_only_lists_own_completed_tickets_and_allows_delete(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $otherStaff = User::factory()->create(['username' => 'staff2', 'role' => User::ROLE_STAFF]);

        $ownCompleted = Ticket::factory()->completed()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-0201',
            'title' => 'Tiket selesai milik sendiri',
        ]);
        $ownPending = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-0202',
            'title' => 'Tiket belum selesai',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);
        $otherCompleted = Ticket::factory()->completed()->create([
            'user_id' => $otherStaff->id,
            'ticket_code' => 'TKT-0203',
            'title' => 'Tiket selesai milik orang lain',
        ]);

        $this->actingAs($staff)
            ->get('/staff/history-ticket')
            ->assertOk()
            ->assertSee('TKT-0201')
            ->assertDontSee('TKT-0202')
            ->assertDontSee('TKT-0203');

        // Cannot delete unfinished or other user's ticket.
        $this->actingAs($staff)->delete("/staff/history-ticket/{$ownPending->id}")->assertForbidden();
        $this->actingAs($staff)->delete("/staff/history-ticket/{$otherCompleted->id}")->assertForbidden();

        // Can delete own completed ticket.
        $this->actingAs($staff)
            ->delete("/staff/history-ticket/{$ownCompleted->id}")
            ->assertRedirect('/staff/history-ticket')
            ->assertSessionHas('status', 'Ticket berhasil dihapus.');

        $this->assertDatabaseMissing('tickets', ['id' => $ownCompleted->id]);
    }

    public function test_staff_can_access_help_center_account_password_and_all_notifications(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $ticket = Ticket::factory()->create(['user_id' => $staff->id, 'ticket_code' => 'TKT-0301']);
        TicketNotification::factory()->create([
            'ticket_id' => $ticket->id,
            'message' => 'Tiket Anda sedang dijadwalkan untuk pengecekan.',
        ]);

        $this->actingAs($staff)
            ->get('/staff/pusat-bantuan')
            ->assertOk()
            ->assertSee('Pusat Bantuan')
            ->assertSee('Cara Menggunakan Portal Ticketing');

        $this->actingAs($staff)
            ->get('/staff/akun')
            ->assertOk()
            ->assertSee('Akun & Manajemen Password')
            ->assertSee('Ubah Kata Sandi');

        $this->actingAs($staff)
            ->get('/staff/notifikasi')
            ->assertOk()
            ->assertSee('Manajemen Notifikasi')
            ->assertSee('TKT-0301')
            ->assertSee('Tiket Anda sedang dijadwalkan untuk pengecekan.');
    }

    public function test_staff_submitter_can_mark_own_in_progress_ticket_as_completed_only(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $otherStaff = User::factory()->create(['username' => 'staff2', 'role' => User::ROLE_STAFF]);

        $ownInProgress = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-0351',
            'title' => 'Perbaikan proyektor ruang A',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $ownPending = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-0352',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $otherInProgress = Ticket::factory()->create([
            'user_id' => $otherStaff->id,
            'ticket_code' => 'TKT-0353',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($staff)
            ->get('/staff/membuat-tiket')
            ->assertOk()
            ->assertSee('TKT-0351')
            ->assertSee('Tandai Selesai');

        // Tidak boleh menandai selesai tiket milik orang lain.
        $this->actingAs($staff)
            ->patch("/staff/tiket/{$otherInProgress->id}/complete", [
                'completion_comment' => 'Percobaan selesai tiket orang lain.',
            ])
            ->assertForbidden();

        // Tidak boleh menandai selesai tiket yang belum in_progress.
        $this->actingAs($staff)
            ->patch("/staff/tiket/{$ownPending->id}/complete", [
                'completion_comment' => 'Belum mulai dikerjakan.',
            ])
            ->assertRedirect('/staff/membuat-tiket');
        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $ownPending->refresh()->status);

        // Pengaju tiket wajib mengisi komentar penyelesaian.
        $this->actingAs($staff)
            ->patch("/staff/tiket/{$ownInProgress->id}/complete", [
                'completion_comment' => '',
            ])
            ->assertSessionHasErrors('completion_comment');

        // Pengaju tiket dapat menandai selesai tiket miliknya yang in_progress disertai komentar.
        $this->actingAs($staff)
            ->patch("/staff/tiket/{$ownInProgress->id}/complete", [
                'completion_comment' => 'Proyektor sudah diperbaiki dan diuji normal.',
            ])
            ->assertRedirect('/staff/membuat-tiket');

        $ownInProgress->refresh();
        $this->assertSame(Ticket::STATUS_SELESAI, $ownInProgress->status);
        $this->assertSame('Proyektor sudah diperbaiki dan diuji normal.', $ownInProgress->completion_comment);
        $this->assertNotNull($ownInProgress->completed_at);
    }

    public function test_user_role_has_identical_functionality_to_staff(): void
    {
        $user = User::factory()->create([
            'name' => 'User Demo',
            'username' => 'user',
            'role' => User::ROLE_USER,
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Membuat Ticket')
            ->assertDontSee('Service Katalog')
            ->assertSee('History Ticket')
            ->assertSee('Pusat Bantuan')
            ->assertSee('Akun')
            ->assertSee('Manajemen Notifikasi');

        $this->actingAs($user)->get('/staff/membuat-tiket')->assertOk();
        $this->actingAs($user)->get('/staff/history-ticket')->assertOk();
        $this->actingAs($user)->get('/staff/pusat-bantuan')->assertOk();
        $this->actingAs($user)->get('/staff/akun')->assertOk();
        $this->actingAs($user)->get('/staff/notifikasi')->assertOk();

        $sik = Application::query()->where('name', 'Sistem Informasi Keuangan')->firstOrFail();

        $this->actingAs($user)
            ->post('/staff/membuat-tiket', [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
                'title' => 'Ekspor laporan transaksi bulanan SIK',
                'application_id' => $sik->id,
                'description' => 'Mohon tambahkan tombol ekspor CSV untuk laporan transaksi.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/staff/membuat-tiket');

        $ticket = Ticket::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $ticket->status);

        $ticket->update(['status' => Ticket::STATUS_IN_PROGRESS]);

        $this->actingAs($user)
            ->patch("/staff/tiket/{$ticket->id}/complete", [
                'completion_comment' => 'Fitur ekspor sudah berfungsi dengan baik.',
            ])
            ->assertRedirect('/staff/membuat-tiket');

        $this->assertSame(Ticket::STATUS_SELESAI, $ticket->refresh()->status);
        $this->assertSame('Fitur ekspor sudah berfungsi dengan baik.', $ticket->completion_comment);
    }
}
