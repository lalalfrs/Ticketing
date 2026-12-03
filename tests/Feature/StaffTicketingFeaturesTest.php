<?php

namespace Tests\Feature;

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
        $this->actingAs($admin)->get('/staff/service-katalog')->assertForbidden();
        $this->actingAs($admin)->get('/staff/history-ticket')->assertForbidden();
        $this->actingAs($admin)->get('/staff/pusat-bantuan')->assertForbidden();
        $this->actingAs($admin)->get('/staff/akun')->assertForbidden();
        $this->actingAs($admin)->get('/staff/notifikasi')->assertForbidden();
    }

    public function test_staff_dashboard_and_sidebar_display_all_six_features(): void
    {
        $staff = User::factory()->create([
            'name' => 'Staff Ticketing',
            'username' => 'staff',
            'role' => User::ROLE_STAFF,
        ]);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Membuat Tiket')
            ->assertSee('Service Katalog')
            ->assertSee('History Ticket')
            ->assertSee('Pusat Bantuan')
            ->assertSee('Akun')
            ->assertSee('Manajemen Notifikasi')
            ->assertDontSee('Total Mata Kuliah Diampu');
    }

    public function test_staff_can_browse_service_catalog_and_submit_ticket_waiting_for_it_head_approval(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get('/staff/service-katalog')
            ->assertOk()
            ->assertSee('Service Katalog')
            ->assertSee('Perbaikan Perangkat Keras')
            ->assertSee('Pilih Layanan Ini');

        $this->actingAs($staff)
            ->post('/staff/membuat-tiket', [
                'service_category' => 'Perbaikan Perangkat Keras',
                'title' => 'Printer lantai 2 macet',
                'description' => 'Kertas sering tersangkut saat mencetak dokumen laporan.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/staff/membuat-tiket');

        $ticket = Ticket::query()->where('user_id', $staff->id)->firstOrFail();

        $this->assertSame(Ticket::STATUS_PENDING_APPROVAL, $ticket->status);
        $this->assertSame('Menunggu approval kepala staff IT', $ticket->progress_note);
        $this->assertSame('Perbaikan Perangkat Keras', $ticket->service_category);

        $this->actingAs($staff)
            ->get('/staff/membuat-tiket')
            ->assertOk()
            ->assertSee('Printer lantai 2 macet')
            ->assertSee('Menunggu Approval Kepala Staff IT');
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
            ->assertSessionHas('status', 'Tiket berhasil dihapus');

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
            ->assertSee('Akun & Management Password')
            ->assertSee('Ubah Kata Sandi');

        $this->actingAs($staff)
            ->get('/staff/notifikasi')
            ->assertOk()
            ->assertSee('Manajemen Notifikasi')
            ->assertSee('TKT-0301')
            ->assertSee('Tiket Anda sedang dijadwalkan untuk pengecekan.');
    }
}
