<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTicketingFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_ticketing_pages(): void
    {
        $staff = User::factory()->create(['username' => 'staff']);

        $this->actingAs($staff)->get('/admin/tiket-tracking')->assertForbidden();
        $this->actingAs($staff)->get('/admin/activity-logs')->assertForbidden();
        $this->actingAs($staff)->get('/admin/history-ticket')->assertForbidden();
        $this->actingAs($staff)->get('/admin/notifikasi')->assertForbidden();
        $this->actingAs($staff)->get('/admin/manajemen-pengguna')->assertForbidden();
    }

    public function test_admin_can_view_update_progress_and_complete_ticket_then_view_detail(): void
    {
        $admin = User::factory()->create(['username' => 'admin']);
        $requester = User::factory()->create(['name' => 'Staff Ticketing', 'username' => 'staff']);

        $ticket = Ticket::factory()->create([
            'user_id' => $requester->id,
            'ticket_code' => 'TKT-0001',
            'title' => 'Kendala akses portal',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($admin)
            ->get('/admin/tiket-tracking')
            ->assertOk()
            ->assertSee('TKT-0001')
            ->assertSee('Status: In Progress')
            ->assertSee('Update Progress')
            ->assertSee('Ubah Status ke Selesai');

        // Ticket still in progress redirects back to tracking if detail URL is opened directly.
        $this->actingAs($admin)
            ->get("/admin/tiket-tracking/{$ticket->id}")
            ->assertRedirect('/admin/tiket-tracking');

        // Update progress keeps status as in_progress.
        $this->actingAs($admin)
            ->patch("/admin/tiket-tracking/{$ticket->id}/progress", [
                'progress_note' => 'Sedang dilakukan pengecekan akun oleh tim IT.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/tiket-tracking');

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->status);
        $this->assertSame('Sedang dilakukan pengecekan akun oleh tim IT.', $ticket->progress_note);

        // Changing status to selesai requires completion comment and redirects to ticket detail page.
        $this->actingAs($admin)
            ->patch("/admin/tiket-tracking/{$ticket->id}/complete", [
                'completion_comment' => 'Akses portal sudah dipulihkan dan terverifikasi.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect("/admin/tiket-tracking/{$ticket->id}");

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_SELESAI, $ticket->status);
        $this->assertSame('Akses portal sudah dipulihkan dan terverifikasi.', $ticket->completion_comment);
        $this->assertNotNull($ticket->completed_at);

        $this->actingAs($admin)
            ->get("/admin/tiket-tracking/{$ticket->id}")
            ->assertOk()
            ->assertSee('Detail Ticket TKT-0001')
            ->assertSee('Status: Selesai')
            ->assertSee('Sedang dilakukan pengecekan akun oleh tim IT.')
            ->assertSee('Akses portal sudah dipulihkan dan terverifikasi.');
    }

    public function test_login_and_logout_are_recorded_and_visible_in_activity_logs(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@ticketing.test',
        ]);

        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => ActivityLog::ACTION_LOGIN,
        ]);

        $this->post('/logout')->assertRedirect('/');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => ActivityLog::ACTION_LOGOUT,
        ]);

        $this->actingAs($admin)
            ->get('/admin/activity-logs')
            ->assertOk()
            ->assertSee('Pilih Aktivitas yang Ingin Dilihat')
            ->assertSee(route('admin.tickets.tracking'), false)
            ->assertSee(route('admin.tickets.history'), false)
            ->assertSee('Aktivitas Login dan Logout User')
            ->assertSee('Login')
            ->assertSee('Logout');
    }

    public function test_admin_can_view_all_history_tickets_and_delete_history(): void
    {
        $admin = User::factory()->create(['username' => 'admin']);
        $ticket = Ticket::factory()->completed()->create([
            'ticket_code' => 'TKT-0099',
            'title' => 'Permintaan reset akun',
        ]);

        $this->actingAs($admin)
            ->get('/admin/history-ticket')
            ->assertOk()
            ->assertSee('TKT-0099')
            ->assertSee('Permintaan reset akun')
            ->assertSee('Hapus History')
            ->assertSee('Validasi Penghapusan History');

        $this->actingAs($admin)
            ->delete("/admin/history-ticket/{$ticket->id}")
            ->assertRedirect('/admin/history-ticket')
            ->assertSessionHas('status', 'History berhasil dihapus');

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_admin_can_view_push_and_delete_notifications_for_pending_projects(): void
    {
        $admin = User::factory()->create(['username' => 'admin']);
        $pendingTicket = Ticket::factory()->create([
            'ticket_code' => 'TKT-0101',
            'title' => 'Projek migrasi server',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);
        $completedTicket = Ticket::factory()->completed()->create([
            'ticket_code' => 'TKT-0102',
            'title' => 'Projek sudah tuntas',
        ]);

        // Completed ticket cannot be pushed as a pending project notification.
        $this->actingAs($admin)
            ->post('/admin/notifikasi', [
                'ticket_id' => $completedTicket->id,
                'message' => 'Tidak boleh terkirim',
            ])
            ->assertSessionHasErrors('ticket_id');

        // Push notification for pending project succeeds.
        $this->actingAs($admin)
            ->post('/admin/notifikasi', [
                'ticket_id' => $pendingTicket->id,
                'message' => 'Mohon segera tindak lanjuti projek migrasi server.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/notifikasi')
            ->assertSessionHas('status', 'Notifikasi terkirim');

        $notification = TicketNotification::query()->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/notifikasi')
            ->assertOk()
            ->assertSee('Manajemen Notifikasi')
            ->assertSee('TKT-0101')
            ->assertSee('Mohon segera tindak lanjuti projek migrasi server.')
            ->assertSee('Hapus Notifikasi')
            ->assertSee('Validasi Penghapusan Notifikasi');

        // Delete notification after validation succeeds.
        $this->actingAs($admin)
            ->delete("/admin/notifikasi/{$notification->id}")
            ->assertRedirect('/admin/notifikasi')
            ->assertSessionHas('status', 'Notifikasi dihapus');

        $this->assertDatabaseMissing('ticket_notifications', ['id' => $notification->id]);
    }

    public function test_admin_can_add_usable_user_account_and_delete_user_account(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post('/admin/manajemen-pengguna', [
                'username' => 'operator_baru',
                'password' => 'password123',
                'role' => User::ROLE_STAFF,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/manajemen-pengguna')
            ->assertSessionHas('status', 'Akun sudah bisa digunakan');

        $createdUser = User::query()->where('username', 'operator_baru')->firstOrFail();
        $this->assertSame(User::ROLE_STAFF, $createdUser->role);
        $this->assertNotNull($createdUser->email_verified_at);

        // Verify admin cannot delete self.
        $this->actingAs($admin)
            ->delete("/admin/manajemen-pengguna/{$admin->id}")
            ->assertSessionHasErrors('delete_user');

        // Verify admin can delete another user.
        $this->actingAs($admin)
            ->delete("/admin/manajemen-pengguna/{$createdUser->id}")
            ->assertRedirect('/admin/manajemen-pengguna')
            ->assertSessionHas('status', 'Akun terhapus');

        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }

    public function test_admin_dashboard_displays_ticketing_features_instead_of_legacy_lms_widgets(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        Ticket::factory()->create(['ticket_code' => 'TKT-0555', 'title' => 'Perbaikan jaringan']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ticket In Progress')
            ->assertSee('Ticket Selesai')
            ->assertSee('Total Notifikasi')
            ->assertSee('Total Pengguna')
            ->assertSee('TKT-0555')
            ->assertSee('Manajemen Pengguna')
            ->assertDontSee('Total Mata Kuliah Diampu')
            ->assertDontSee('Jadwal Kuliah Hari Ini')
            ->assertDontSee('Presensi Mahasiswa')
            ->assertDontSee('Laporan BKD');
    }
}
