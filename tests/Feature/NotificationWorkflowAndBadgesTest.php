<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class NotificationWorkflowAndBadgesTest extends TestCase
{
    use RefreshDatabase;

    private function assertNavBadge(TestResponse $response, string $type, string $expectedCount): void
    {
        $content = $response->getContent();
        $pattern = '/data-nav-badge="'.preg_quote($type, '/').'"[^>]*>\s*'.preg_quote($expectedCount, '/').'\s*<\/span>/s';

        $this->assertMatchesRegularExpression(
            $pattern,
            $content,
            "Expected sidebar badge [{$type}] to display [{$expectedCount}]."
        );
    }

    private function assertNoNavBadge(TestResponse $response, string $type): void
    {
        $this->assertStringNotContainsString(
            'data-nav-badge="'.$type.'"',
            $response->getContent(),
            "Expected sidebar badge [{$type}] not to be rendered."
        );
    }

    public function test_staff_ticket_submission_notifies_all_it_heads_and_increments_approval_and_notification_badges(): void
    {
        $staff = User::factory()->create(['name' => 'Staff Akademik', 'username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHeadPrimary = User::factory()->create(['name' => 'Head of IT', 'username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $itHeadSecondary = User::factory()->create(['name' => 'Wakil Kepala IT', 'username' => 'kepala_it_2', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['name' => 'Kepala KSR', 'username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $this->actingAs($staff)
            ->post(route('staff.tickets.store'), [
                'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
                'title' => 'Kendala sinkronisasi jadwal SIA',
                'application_id' => $sia->id,
                'description' => 'Jadwal kelas tidak muncul pada halaman dosen.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('staff.tickets.create'));

        $ticketOne = Ticket::query()->latest('id')->firstOrFail();

        $this->assertDatabaseHas('ticket_notifications', [
            'ticket_id' => $ticketOne->id,
            'sent_by' => $staff->id,
            'recipient_id' => $itHeadPrimary->id,
        ]);
        $this->assertDatabaseHas('ticket_notifications', [
            'ticket_id' => $ticketOne->id,
            'sent_by' => $staff->id,
            'recipient_id' => $itHeadSecondary->id,
        ]);
        $this->assertDatabaseMissing('ticket_notifications', [
            'ticket_id' => $ticketOne->id,
            'recipient_id' => $dewan->id,
        ]);

        $itHeadDashboard = $this->actingAs($itHeadPrimary)->get('/dashboard')->assertOk();
        $this->assertNavBadge($itHeadDashboard, 'approvals', '1');
        $this->assertNavBadge($itHeadDashboard, 'notifications', '1');
        $itHeadDashboard->assertSee('Kendala sinkronisasi jadwal SIA')->assertSee('Baru');

        $dewanDashboard = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNoNavBadge($dewanDashboard, 'approvals');
        $this->assertNoNavBadge($dewanDashboard, 'notifications');

        $this->actingAs($staff)
            ->post(route('staff.tickets.store'), [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
                'title' => 'Tambah ekspor rekap absensi',
                'application_id' => $sia->id,
                'description' => 'Butuh ekspor rekap absensi per semester.',
            ])
            ->assertSessionHasNoErrors();

        $itHeadSecondCheck = $this->actingAs($itHeadPrimary)->get('/dashboard')->assertOk();
        $this->assertNavBadge($itHeadSecondCheck, 'approvals', '2');
        $this->assertNavBadge($itHeadSecondCheck, 'notifications', '2');

        $itHeadNotificationsPage = $this->actingAs($itHeadPrimary)
            ->get(route('it-head.notifications.index'))
            ->assertOk()
            ->assertSee('Kendala sinkronisasi jadwal SIA')
            ->assertSee('Tambah ekspor rekap absensi')
            ->assertSee('Baru');
        $this->assertNavBadge($itHeadNotificationsPage, 'approvals', '2');
        $this->assertNoNavBadge($itHeadNotificationsPage, 'notifications');

        $itHeadAfterRead = $this->actingAs($itHeadPrimary)->get('/dashboard')->assertOk();
        $this->assertNavBadge($itHeadAfterRead, 'approvals', '2');
        $this->assertNoNavBadge($itHeadAfterRead, 'notifications');

        $secondaryCheck = $this->actingAs($itHeadSecondary)->get('/dashboard')->assertOk();
        $this->assertNavBadge($secondaryCheck, 'approvals', '2');
        $this->assertNavBadge($secondaryCheck, 'notifications', '2');
    }

    public function test_it_head_approval_notifies_staff_and_dewan_and_updates_badges_for_both_roles(): void
    {
        $staff = User::factory()->create(['name' => 'Staff Layanan', 'username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['name' => 'Head of IT', 'username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['name' => 'Kepala KSR', 'username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $this->actingAs($staff)->post(route('staff.tickets.store'), [
            'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
            'title' => 'Perbaikan portal nilai',
            'application_id' => $sia->id,
            'description' => 'Nilai tidak tersimpan otomatis.',
        ])->assertSessionHasNoErrors();

        $this->actingAs($staff)->post(route('staff.tickets.store'), [
            'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
            'title' => 'Filter jurusan pada laporan',
            'application_id' => $sia->id,
            'description' => 'Tambahkan filter jurusan.',
        ])->assertSessionHasNoErrors();

        $tickets = Ticket::query()->orderBy('id')->get();
        $this->assertCount(2, $tickets);

        $this->actingAs($itHead)
            ->patch(route('it-head.approvals.approve', $tickets[0]), [
                'estimated_duration' => '2 hari kerja',
                'urgency' => Ticket::URGENCY_URGEN,
                'complexity' => Ticket::COMPLEXITY_MEDIUM,
            ])
            ->assertRedirect(route('it-head.approvals.index'));

        $itHeadAfterFirst = $this->actingAs($itHead)->get(route('it-head.approvals.index'))->assertOk();
        $this->assertNavBadge($itHeadAfterFirst, 'approvals', '1');

        $this->actingAs($itHead)
            ->patch(route('it-head.tickets.approve', $tickets[1]), [
                'estimated_duration' => '3 hari kerja',
                'urgency' => Ticket::URGENCY_NON_URGEN,
                'complexity' => Ticket::COMPLEXITY_EASY,
            ])
            ->assertRedirect(route('it-head.tickets.index', ['filter' => 'disetujui']));

        $itHeadAfterSecond = $this->actingAs($itHead)->get(route('it-head.approvals.index'))->assertOk();
        $this->assertNoNavBadge($itHeadAfterSecond, 'approvals');

        $staffDashboard = $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->assertNavBadge($staffDashboard, 'notifications', '2');

        $staffNotifPage = $this->actingAs($staff)
            ->get(route('staff.notifications.index'))
            ->assertOk()
            ->assertSee('diterima oleh Kepala Staff IT')
            ->assertSee('Perbaikan portal nilai')
            ->assertSee('Filter jurusan pada laporan')
            ->assertSee('Lihat Detail Ticket');
        $this->assertNoNavBadge($staffNotifPage, 'notifications');

        $dewanDashboard = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNavBadge($dewanDashboard, 'approvals', '2');
        $this->assertNavBadge($dewanDashboard, 'notifications', '2');

        $firstDewanNotif = TicketNotification::query()
            ->where('recipient_id', $dewan->id)
            ->orderBy('id')
            ->firstOrFail();

        $dewanDetail = $this->actingAs($dewan)
            ->get(route('dewan.notifications.show', $firstDewanNotif))
            ->assertOk()
            ->assertSee('Tinjau di Persetujuan Permintaan');
        $this->assertNavBadge($dewanDetail, 'approvals', '2');
        $this->assertNavBadge($dewanDetail, 'notifications', '1');
    }

    public function test_it_head_rejection_notifies_staff_and_decrements_it_head_approval_badge(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $this->actingAs($staff)->post(route('staff.tickets.store'), [
            'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
            'title' => 'Pengajuan belum lengkap',
            'application_id' => $sia->id,
            'description' => 'Mohon bantuannya.',
        ])->assertSessionHasNoErrors();

        $ticket = Ticket::query()->firstOrFail();

        $this->actingAs($itHead)
            ->patch(route('it-head.approvals.reject', $ticket), [
                'rejection_reason' => 'Mohon lengkapi tangkapan layar kendala.',
            ])
            ->assertRedirect(route('it-head.approvals.index'));

        $itHeadApprovals = $this->actingAs($itHead)->get(route('it-head.approvals.index'))->assertOk();
        $this->assertNoNavBadge($itHeadApprovals, 'approvals');

        $dewanDashboard = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNoNavBadge($dewanDashboard, 'approvals');
        $this->assertNoNavBadge($dewanDashboard, 'notifications');

        $staffDashboard = $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->assertNavBadge($staffDashboard, 'notifications', '1');

        $this->actingAs($staff)
            ->get(route('staff.notifications.index'))
            ->assertOk()
            ->assertSee('ditolak oleh Kepala Staff IT')
            ->assertSee('Mohon lengkapi tangkapan layar kendala.');
    }

    public function test_dewan_approval_and_rejection_notify_staff_it_head_and_admin_and_update_badges(): void
    {
        $admin = User::factory()->create(['name' => 'Administrator', 'username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['name' => 'Staff Ticketing', 'username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['name' => 'Head of IT', 'username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['name' => 'Kepala KSR', 'username' => 'dewan', 'role' => User::ROLE_DEWAN]);

        $ticketApprove = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-DWN-01',
            'title' => 'Integrasi SSO kampus',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        $ticketReject = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-DWN-02',
            'title' => 'Lisensi perangkat tambahan',
            'status' => Ticket::STATUS_PENDING_KSR,
        ]);

        $dewanBefore = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNavBadge($dewanBefore, 'approvals', '2');

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $ticketApprove))
            ->assertRedirect(route('dewan.approvals.index'));

        $dewanMiddle = $this->actingAs($dewan)->get(route('dewan.approvals.index'))->assertOk();
        $this->assertNavBadge($dewanMiddle, 'approvals', '1');

        $adminAfterApprove = $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->assertNavBadge($adminAfterApprove, 'notifications', '1');

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.reject', $ticketReject), [
                'rejection_reason' => 'Ditunda hingga anggaran kuartal berikutnya.',
            ])
            ->assertRedirect(route('dewan.tickets.rejected', $ticketReject));

        $dewanAfter = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNoNavBadge($dewanAfter, 'approvals');

        $staffDashboard = $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->assertNavBadge($staffDashboard, 'notifications', '2');

        $itHeadDashboard = $this->actingAs($itHead)->get('/dashboard')->assertOk();
        $this->assertNavBadge($itHeadDashboard, 'notifications', '2');

        $this->actingAs($itHead)
            ->get(route('it-head.notifications.index'))
            ->assertOk()
            ->assertSee('TKT-DWN-01')
            ->assertSee('diterima oleh Kepala KSR')
            ->assertSee('TKT-DWN-02')
            ->assertSee('ditolak oleh Kepala KSR')
            ->assertSee('Ditunda hingga anggaran kuartal berikutnya.');

        $adminNotifPage = $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('TKT-DWN-01')
            ->assertSee('Penerima: Administrator');
        $this->assertNoNavBadge($adminNotifPage, 'notifications');
    }

    public function test_it_head_direct_ticket_creation_notifies_dewan_and_avoids_duplicate_on_dewan_decision(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $itHead = User::factory()->create(['name' => 'Head of IT', 'username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['name' => 'Kepala KSR', 'username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $app = Application::query()->firstOrFail();

        $this->actingAs($itHead)
            ->post(route('it-head.tickets.store'), [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_APLIKASI,
                'title' => 'Pengadaan monitoring server',
                'application_id' => $app->id,
                'description' => 'Monitoring performa server utama.',
            ])
            ->assertSessionHasNoErrors();

        $ticket = Ticket::query()->where('user_id', $itHead->id)->firstOrFail();

        $dewanDashboard = $this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk();
        $this->assertNavBadge($dewanDashboard, 'approvals', '1');
        $this->assertNavBadge($dewanDashboard, 'notifications', '1');

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $ticket))
            ->assertRedirect(route('dewan.approvals.index'));

        $this->assertSame(
            1,
            TicketNotification::query()
                ->where('ticket_id', $ticket->id)
                ->where('recipient_id', $itHead->id)
                ->count()
        );
        $this->assertSame(
            1,
            TicketNotification::query()
                ->where('ticket_id', $ticket->id)
                ->where('recipient_id', $admin->id)
                ->count()
        );

        $itHeadDashboard = $this->actingAs($itHead)->get('/dashboard')->assertOk();
        $this->assertNavBadge($itHeadDashboard, 'notifications', '1');
    }

    public function test_admin_progress_update_completion_and_broadcast_read_isolation(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['username' => 'dewan', 'role' => User::ROLE_DEWAN]);

        $ticket = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-PRG-01',
            'title' => 'Perbaikan modul presensi',
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.tickets.progress', $ticket), [
                'progress_note' => 'Sedang uji coba patch di staging.',
            ])
            ->assertRedirect(route('admin.tickets.tracking'));

        $this->assertNavBadge($this->actingAs($staff)->get('/dashboard')->assertOk(), 'notifications', '1');
        $this->assertNavBadge($this->actingAs($itHead)->get('/dashboard')->assertOk(), 'notifications', '1');

        $this->actingAs($admin)
            ->post(route('admin.notifications.store'), [
                'ticket_id' => $ticket->id,
                'message' => 'Pengingat jadwal pemeliharaan sistem malam ini.',
            ])
            ->assertRedirect(route('admin.notifications.index'));

        // Sender admin should not receive an unread badge for their own broadcast.
        $this->assertNoNavBadge($this->actingAs($admin)->get('/dashboard')->assertOk(), 'notifications');

        // Staff, Head of IT, and Dewan all see the broadcast added to their unread badge.
        $this->assertNavBadge($this->actingAs($staff)->get('/dashboard')->assertOk(), 'notifications', '2');
        $this->assertNavBadge($this->actingAs($itHead)->get('/dashboard')->assertOk(), 'notifications', '2');
        $this->assertNavBadge($this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk(), 'notifications', '1');

        // Reading notifications as Staff must not mark the broadcast as read for Head of IT or Dewan.
        $this->actingAs($staff)->get(route('staff.notifications.index'))->assertOk();
        $this->assertNoNavBadge($this->actingAs($staff)->get('/dashboard')->assertOk(), 'notifications');
        $this->assertNavBadge($this->actingAs($itHead)->get('/dashboard')->assertOk(), 'notifications', '2');
        $this->assertNavBadge($this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk(), 'notifications', '1');

        // Completing the ticket notifies Staff, Head of IT, and Dewan.
        $this->actingAs($admin)
            ->patch(route('admin.tickets.complete', $ticket), [
                'completion_comment' => 'Patch sudah diterapkan ke produksi.',
            ])
            ->assertRedirect(route('admin.tickets.show', $ticket));

        $this->assertNavBadge($this->actingAs($staff)->get('/dashboard')->assertOk(), 'notifications', '1');
        $this->assertNavBadge($this->actingAs($itHead)->get('/dashboard')->assertOk(), 'notifications', '3');
        $this->assertNavBadge($this->actingAs($dewan)->get(route('dewan.dashboard'))->assertOk(), 'notifications', '2');
        $this->assertNoNavBadge($this->actingAs($admin)->get('/dashboard')->assertOk(), 'notifications');
    }

    public function test_users_cannot_view_or_delete_other_users_personal_notifications(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['username' => 'dewan', 'role' => User::ROLE_DEWAN]);

        $staffPersonalNotification = TicketNotification::factory()->create([
            'recipient_id' => $staff->id,
            'message' => 'Notifikasi khusus staff.',
        ]);

        $this->actingAs($itHead)
            ->get(route('it-head.notifications.show', $staffPersonalNotification))
            ->assertForbidden();

        $this->actingAs($itHead)
            ->delete(route('it-head.notifications.destroy', $staffPersonalNotification))
            ->assertForbidden();

        $this->actingAs($dewan)
            ->get(route('dewan.notifications.show', $staffPersonalNotification))
            ->assertForbidden();

        $this->actingAs($dewan)
            ->delete(route('dewan.notifications.destroy', $staffPersonalNotification))
            ->assertForbidden();

        $this->assertDatabaseHas('ticket_notifications', ['id' => $staffPersonalNotification->id]);
    }
}
