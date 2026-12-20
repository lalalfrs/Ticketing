<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesApprovalCommentsAndActivityLogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_provisions_only_four_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $users = User::query()->get();

        $this->assertCount(4, $users);
        $this->assertEqualsCanonicalizing(
            [User::ROLE_ADMIN, User::ROLE_STAFF, User::ROLE_HEAD_OF_IT, User::ROLE_DEWAN],
            $users->pluck('role')->all(),
        );
        $this->assertDatabaseMissing('users', ['email' => 'user@ticketing.test']);
    }

    public function test_it_head_and_dewan_can_approve_with_optional_comments_or_leave_blank(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['username' => 'dewan', 'role' => User::ROLE_DEWAN]);

        $ticketWithComments = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-CMT-01',
            'title' => 'Integrasi modul pembayaran baru',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $ticketWithoutComments = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-CMT-02',
            'title' => 'Perbaikan cetak laporan bulanan',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        // 1. Kepala Staff IT menyetujui dengan komentar opsional.
        $this->actingAs($itHead)
            ->patch(route('it-head.approvals.approve', $ticketWithComments), [
                'estimated_duration' => '3 hari kerja',
                'urgency' => Ticket::URGENCY_URGEN,
                'complexity' => Ticket::COMPLEXITY_MEDIUM,
                'approval_comment' => 'Pastikan kompatibel dengan API keuangan versi terbaru.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('it-head.approvals.index'));

        $ticketWithComments->refresh();
        $this->assertSame(
            'Pastikan kompatibel dengan API keuangan versi terbaru.',
            $ticketWithComments->it_head_approval_comment,
        );

        // Komentar Kepala Staff IT terlihat di halaman Persetujuan Kepala KSR dan di notifikasi.
        $this->actingAs($dewan)
            ->get(route('dewan.approvals.index'))
            ->assertOk()
            ->assertSee('Pastikan kompatibel dengan API keuangan versi terbaru.')
            ->assertSee('Komentar Persetujuan');

        $this->assertTrue(
            TicketNotification::query()
                ->where('ticket_id', $ticketWithComments->id)
                ->where('recipient_id', $staff->id)
                ->where('message', 'like', '%Pastikan kompatibel dengan API keuangan versi terbaru.%')
                ->exists()
        );

        // 2. Kepala KSR menyetujui dengan komentar opsional.
        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $ticketWithComments), [
                'approval_comment' => 'Disetujui, jadwalkan rilis pada akhir pekan.',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dewan.approvals.index'));

        $ticketWithComments->refresh();
        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticketWithComments->status);
        $this->assertSame(
            'Pastikan kompatibel dengan API keuangan versi terbaru.',
            $ticketWithComments->it_head_approval_comment,
        );
        $this->assertSame(
            'Disetujui, jadwalkan rilis pada akhir pekan.',
            $ticketWithComments->dewan_approval_comment,
        );

        // Kedua komentar tampil pada halaman detail Staff, Kepala Staff IT, Kepala KSR, dan tracking Admin.
        foreach ([
            [$staff, route('staff.tickets.show', $ticketWithComments)],
            [$itHead, route('it-head.monitoring.show', $ticketWithComments)],
            [$dewan, route('dewan.tickets.show', $ticketWithComments)],
            [$dewan, route('dewan.history.show', $ticketWithComments)],
            [$admin, route('admin.tickets.tracking')],
        ] as [$actor, $url]) {
            $this->actingAs($actor)
                ->get($url)
                ->assertOk()
                ->assertSee('Pastikan kompatibel dengan API keuangan versi terbaru.')
                ->assertSee('Disetujui, jadwalkan rilis pada akhir pekan.');
        }

        // 3. Persetujuan tanpa komentar tetap valid dan menyimpan null.
        $this->actingAs($itHead)
            ->patch(route('it-head.tickets.approve', $ticketWithoutComments), [
                'estimated_duration' => '1 hari kerja',
                'urgency' => Ticket::URGENCY_NON_URGEN,
                'complexity' => Ticket::COMPLEXITY_EASY,
                'approval_comment' => '   ',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($dewan)
            ->patch(route('dewan.approvals.approve', $ticketWithoutComments))
            ->assertSessionHasNoErrors();

        $ticketWithoutComments->refresh();
        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticketWithoutComments->status);
        $this->assertNull($ticketWithoutComments->it_head_approval_comment);
        $this->assertNull($ticketWithoutComments->dewan_approval_comment);
    }

    public function test_activity_logs_record_actions_and_web_routes_for_all_four_roles(): void
    {
        $admin = User::factory()->create(['name' => 'Admin ERP', 'username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['name' => 'Staff ERP', 'username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['name' => 'Kepala IT ERP', 'username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $dewan = User::factory()->create(['name' => 'Kepala KSR ERP', 'username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $application = Application::query()->firstOrFail();

        // Staff membuka halaman dan mengajukan ticket.
        $this->actingAs($staff)->get('/staff/membuat-tiket')->assertOk();
        $this->actingAs($staff)->post('/staff/membuat-tiket', [
            'service_category' => Ticket::CATEGORY_BANTUAN_ERP,
            'title' => 'Pengajuan audit log semua role',
            'application_id' => $application->id,
            'description' => 'Memastikan semua aktivitas tercatat.',
        ])->assertRedirect('/staff/membuat-tiket');

        $ticket = Ticket::query()->where('user_id', $staff->id)->firstOrFail();

        // Kepala Staff IT membuka halaman dan menyetujui ticket.
        $this->actingAs($itHead)->get('/it-head/persetujuan-permintaan')->assertOk();
        $this->actingAs($itHead)->patch(route('it-head.approvals.approve', $ticket), [
            'estimated_duration' => '2 hari kerja',
            'urgency' => Ticket::URGENCY_URGEN,
            'complexity' => Ticket::COMPLEXITY_EASY,
            'approval_comment' => 'Lanjut ke Kepala KSR.',
        ])->assertRedirect(route('it-head.approvals.index'));

        // Kepala KSR membuka halaman dan menyetujui ticket.
        $this->actingAs($dewan)->get('/dewan/persetujuan-permintaan')->assertOk();
        $this->actingAs($dewan)->patch(route('dewan.approvals.approve', $ticket), [
            'approval_comment' => 'Silakan dikerjakan.',
        ])->assertRedirect(route('dewan.approvals.index'));

        // Admin membuka tracking dan memperbarui progres ticket.
        $this->actingAs($admin)->get('/admin/tiket-tracking')->assertOk();
        $this->actingAs($admin)->patch(route('admin.tickets.progress', $ticket), [
            'progress_note' => 'Sedang dalam pengerjaan tim teknis.',
        ])->assertRedirect('/admin/tiket-tracking');

        // Verifikasi log tersimpan lengkap untuk keempat role beserta route webnya.
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $staff->id,
            'action' => ActivityLog::ACTION_CREATE,
            'method' => 'POST',
            'route_name' => 'staff.tickets.store',
            'path' => '/staff/membuat-tiket',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $itHead->id,
            'action' => ActivityLog::ACTION_APPROVE,
            'method' => 'PATCH',
            'route_name' => 'it-head.approvals.approve',
            'path' => "/it-head/persetujuan-permintaan/{$ticket->id}/approve",
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $dewan->id,
            'action' => ActivityLog::ACTION_APPROVE,
            'method' => 'PATCH',
            'route_name' => 'dewan.approvals.approve',
            'path' => "/dewan/persetujuan-permintaan/{$ticket->id}/approve",
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => ActivityLog::ACTION_UPDATE,
            'method' => 'PATCH',
            'route_name' => 'admin.tickets.progress',
            'path' => "/admin/tiket-tracking/{$ticket->id}/progress",
        ]);

        // Halaman Activity Logs Admin menampilkan aktivitas keempat role dan route yang dibuka.
        $this->actingAs($admin)
            ->get('/admin/activity-logs')
            ->assertOk()
            ->assertSee('Staff ERP')
            ->assertSee('Kepala IT ERP')
            ->assertSee('Kepala KSR ERP')
            ->assertSee('Admin ERP')
            ->assertSee('STAFF')
            ->assertSee('KEPALA STAFF IT')
            ->assertSee('KEPALA KSR')
            ->assertSee('ADMIN')
            ->assertSee('/staff/membuat-tiket')
            ->assertSee('/it-head/persetujuan-permintaan')
            ->assertSee('/dewan/persetujuan-permintaan')
            ->assertSee('/admin/tiket-tracking')
            ->assertSee("Menyetujui permintaan ticket {$ticket->ticket_code} (Kepala Staff IT)")
            ->assertSee("Menyetujui permintaan ticket {$ticket->ticket_code} (Kepala KSR)")
            ->assertSee("Memperbarui progres ticket {$ticket->ticket_code}");
    }
}
