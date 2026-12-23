<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationCrudAndTicketFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_applications_are_seeded_by_migration(): void
    {
        $expectedSystems = [
            'Sistem Penerimaan Mahasiswa Baru',
            'Sistem Informasi Akademik',
            'Sistem Informasi HRIS',
            'Sistem Informasi Keuangan',
            'Sistem Informasi Task Management',
            'Sistem Informasi Kedosenan Terpadu',
            'Sistem Informasi Kemahasiswaan & Alumni',
            'Sistem Informasi Kemitraan',
            'Sistem Informasi Penjaminan Mutu',
            'Sistem Informasi Riset & Inovasi',
            'Sistem MNCU Press',
            'Sistem Job Match',
        ];

        foreach ($expectedSystems as $name) {
            $this->assertDatabaseHas('applications', ['name' => $name]);
        }

        foreach (['SIA', 'SIK', 'Website Utama', 'PMB', 'DLL'] as $legacyName) {
            $this->assertDatabaseMissing('applications', ['name' => $legacyName]);
        }
    }

    public function test_ticket_creation_forms_render_three_categories_title_and_modal_application_picker_in_order(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $targets = [
            [$staff, '/staff/membuat-tiket'],
            [$itHead, '/it-head/pembuatan-tiket'],
        ];

        foreach ($targets as [$actor, $url]) {
            $response = $this->actingAs($actor)->get($url);
            $response->assertOk();

            $response->assertDontSee('Bantuan ERP');
            $response->assertSeeInOrder([
                'Kategori Ticket',
                Ticket::CATEGORY_PENAMBAHAN_FITUR,
                Ticket::CATEGORY_PENAMBAHAN_APLIKASI,
                'Judul Permintaan Ticket',
                'Aplikasi Terkait',
                'Pilih Aplikasi Terkait',
                'Deskripsi Permintaan',
            ]);

            $response->assertSee(Ticket::NEW_SYSTEM_APPLICATION_NAME);
            $response->assertSee('aria-haspopup="dialog"', false);
            $response->assertSee('type="search"', false);
            $response->assertDontSee('<select', false);
        }
    }

    public function test_ticket_creation_validates_category_and_application_for_staff_and_it_head(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        $this->actingAs($staff)
            ->post('/staff/membuat-tiket', [
                'service_category' => 'Bantuan ERP',
                'title' => 'Judul kategori lama dihapus',
                'application_id' => 999999,
                'description' => 'Deskripsi uji validasi.',
            ])
            ->assertSessionHasErrors(['service_category', 'application_id']);

        $this->actingAs($staff)
            ->post('/staff/membuat-tiket', [
                'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
                'title' => 'Fitur pada opsi sistem baru tidak boleh',
                'application_id' => Ticket::NEW_SYSTEM_APPLICATION_VALUE,
                'description' => 'Opsi sistem baru hanya untuk kategori penambahan aplikasi baru.',
            ])
            ->assertSessionHasErrors(['application_id']);

        $this->actingAs($itHead)
            ->post('/it-head/pembuatan-tiket', [
                'service_category' => '',
                'title' => 'Judul uji validasi IT Head',
                'application_id' => '',
                'description' => 'Deskripsi uji validasi.',
            ])
            ->assertSessionHasErrors(['service_category', 'application_id']);
    }

    public function test_admin_and_head_of_it_can_perform_full_application_crud_and_rename_syncs_tickets(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);

        // Admin creates a new application.
        $this->actingAs($admin)
            ->post('/manajemen-aplikasi', [
                'name' => 'SIMPEG',
                'description' => 'Sistem Informasi Kepegawaian',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/manajemen-aplikasi');

        $app = Application::query()->where('name', 'SIMPEG')->firstOrFail();

        // Create a ticket linked to SIMPEG.
        $ticket = Ticket::factory()->create([
            'user_id' => $itHead->id,
            'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
            'application_id' => $app->id,
            'application_name' => $app->name,
        ]);

        // Head of IT sees and searches the application, then updates it.
        $this->actingAs($itHead)
            ->get('/manajemen-aplikasi?q=SIMPEG')
            ->assertOk()
            ->assertSee('SIMPEG')
            ->assertSee('Sistem Informasi Kepegawaian');

        $this->actingAs($itHead)
            ->patch("/manajemen-aplikasi/{$app->id}", [
                'name' => 'SIMPEG v2',
                'description' => 'Sistem Kepegawaian Terpadu',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/manajemen-aplikasi');

        $app->refresh();
        $ticket->refresh();
        $this->assertSame('SIMPEG v2', $app->name);
        $this->assertSame('SIMPEG v2', $ticket->application_name);

        // Admin deletes the application; ticket preserves historical application_name snapshot.
        $this->actingAs($admin)
            ->delete("/manajemen-aplikasi/{$app->id}")
            ->assertRedirect('/manajemen-aplikasi');

        $this->assertDatabaseMissing('applications', ['id' => $app->id]);
        $ticket->refresh();
        $this->assertNull($ticket->application_id);
        $this->assertSame('SIMPEG v2', $ticket->application_name);
        $this->assertSame('SIMPEG v2', $ticket->resolvedApplicationName());
    }

    public function test_unauthorized_roles_cannot_manage_applications_but_can_list_for_picker(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $dewan = User::factory()->create(['username' => 'dewan', 'role' => User::ROLE_DEWAN]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        foreach ([$staff, $dewan] as $actor) {
            $this->actingAs($actor)->get('/manajemen-aplikasi')->assertForbidden();
            $this->actingAs($actor)->post('/manajemen-aplikasi', ['name' => 'App Baru'])->assertForbidden();
            $this->actingAs($actor)->patch("/manajemen-aplikasi/{$sia->id}", ['name' => 'SIA Ubah'])->assertForbidden();
            $this->actingAs($actor)->delete("/manajemen-aplikasi/{$sia->id}")->assertForbidden();

            $this->actingAs($actor)
                ->getJson('/aplikasi/daftar?q=SIA')
                ->assertOk()
                ->assertJsonFragment(['name' => 'Sistem Informasi Akademik']);
        }
    }

    public function test_newly_created_tickets_display_submitted_to_approver_status_instead_of_in_progress(): void
    {
        $admin = User::factory()->create(['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $this->actingAs($staff)->post('/staff/membuat-tiket', [
            'service_category' => Ticket::CATEGORY_PENAMBAHAN_APLIKASI,
            'title' => 'Portal layanan magang kampus baru',
            'application_id' => Ticket::NEW_SYSTEM_APPLICATION_VALUE,
            'description' => 'Pengajuan pembuatan website portal magang mahasiswa baru.',
        ])->assertSessionHasNoErrors();

        $newSystemTicket = Ticket::query()->where('user_id', $staff->id)->firstOrFail();
        $this->assertNull($newSystemTicket->application_id);
        $this->assertSame(Ticket::NEW_SYSTEM_APPLICATION_NAME, $newSystemTicket->application_name);
        $this->assertSame(Ticket::NEW_SYSTEM_APPLICATION_NAME, $newSystemTicket->resolvedApplicationName());

        $this->actingAs($itHead)->post('/it-head/pembuatan-tiket', [
            'service_category' => Ticket::CATEGORY_PENAMBAHAN_APLIKASI,
            'title' => 'Sistem repositori dokumen terpusat',
            'application_id' => Ticket::NEW_SYSTEM_APPLICATION_VALUE,
            'description' => 'Permintaan pembangunan sistem baru dari Kepala Staff IT.',
        ])->assertSessionHasNoErrors();

        $itHeadNewSystemTicket = Ticket::query()->where('user_id', $itHead->id)->firstOrFail();
        $this->assertNull($itHeadNewSystemTicket->application_id);
        $this->assertSame(Ticket::NEW_SYSTEM_APPLICATION_NAME, $itHeadNewSystemTicket->resolvedApplicationName());

        $this->actingAs($admin)
            ->get('/admin/tiket-tracking')
            ->assertOk()
            ->assertSee('Sedang Diajukan kepada Kepala Staff IT')
            ->assertSee('Sedang Diajukan kepada Kepala KSR')
            ->assertDontSee('Status: In Progress')
            ->assertDontSee('Status: Selesai');

        $this->actingAs($admin)
            ->get('/admin/history-ticket')
            ->assertOk()
            ->assertSee('Sedang Diajukan kepada Kepala Staff IT')
            ->assertSee('Sedang Diajukan kepada Kepala KSR')
            ->assertDontSee('>In Progress<', false);

        $this->actingAs($itHead)
            ->get('/it-head/pembuatan-tiket')
            ->assertOk()
            ->assertSee('Sedang Diajukan kepada Kepala KSR');
    }

    public function test_staff_can_view_own_ticket_detail_and_cannot_view_other_users_ticket(): void
    {
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);
        $otherStaff = User::factory()->create(['username' => 'staff2', 'role' => User::ROLE_STAFF]);
        $sia = Application::query()->where('name', 'Sistem Informasi Akademik')->firstOrFail();

        $ownTicket = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-STF-01',
            'service_category' => Ticket::CATEGORY_PENAMBAHAN_FITUR,
            'title' => 'Detail tiket milik staff',
            'application_id' => $sia->id,
            'application_name' => $sia->name,
            'complexity' => Ticket::COMPLEXITY_COMPLEX,
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $otherTicket = Ticket::factory()->create([
            'user_id' => $otherStaff->id,
            'ticket_code' => 'TKT-STF-02',
        ]);

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $ownTicket))
            ->assertOk()
            ->assertSee('Detail Ticket TKT-STF-01')
            ->assertSee('Detail tiket milik staff')
            ->assertSee('Sistem Informasi Akademik')
            ->assertSee('Complex')
            ->assertSee('Komentar Penyelesaian');

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $otherTicket))
            ->assertForbidden();

        // Completing from detail page saves comment and redirects back to detail page.
        $this->actingAs($staff)
            ->patch(route('staff.tickets.complete', $ownTicket), [
                'completion_comment' => 'Sudah dicek dan berjalan sesuai kebutuhan.',
                'redirect_to' => 'show',
            ])
            ->assertRedirect(route('staff.tickets.show', $ownTicket));

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $ownTicket))
            ->assertOk()
            ->assertSee('Sudah dicek dan berjalan sesuai kebutuhan.');
    }

    public function test_it_head_detail_page_and_both_management_pages_share_identical_approval_form_with_complexity(): void
    {
        $itHead = User::factory()->create(['username' => 'HeadOfIT', 'role' => User::ROLE_HEAD_OF_IT]);
        $staff = User::factory()->create(['username' => 'staff', 'role' => User::ROLE_STAFF]);

        $ticketForApprove = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-DTL-01',
            'title' => 'Persetujuan dari halaman detail',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        $ticketForReject = Ticket::factory()->create([
            'user_id' => $staff->id,
            'ticket_code' => 'TKT-DTL-02',
            'title' => 'Penolakan dari halaman detail',
            'status' => Ticket::STATUS_PENDING_APPROVAL,
        ]);

        foreach ([
            route('it-head.approvals.index'),
            route('it-head.tickets.index'),
            route('it-head.monitoring.show', $ticketForApprove),
        ] as $url) {
            $this->actingAs($itHead)
                ->get($url)
                ->assertOk()
                ->assertSee('Estimasi Pengerjaan')
                ->assertSee('Status Urgensi')
                ->assertSee('Level Complexity')
                ->assertSee('Easy')
                ->assertSee('Medium')
                ->assertSee('Complex')
                ->assertSee('Alasan Penolakan')
                ->assertDontSee('Fleksibilitas');
        }

        // Approve directly from Detail Tugas page.
        $this->actingAs($itHead)
            ->patch(route('it-head.tickets.approve', $ticketForApprove), [
                'estimated_duration' => 5,
                'urgency' => Ticket::URGENCY_URGEN,
                'complexity' => Ticket::COMPLEXITY_COMPLEX,
                'redirect_to' => 'detail',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('it-head.monitoring.show', $ticketForApprove));

        $ticketForApprove->refresh();
        $this->assertSame(Ticket::STATUS_PENDING_KSR, $ticketForApprove->status);
        $this->assertSame('5 hari', $ticketForApprove->estimated_duration);
        $this->assertSame(Ticket::COMPLEXITY_COMPLEX, $ticketForApprove->complexity);

        // Reject directly from Detail Tugas page.
        $this->actingAs($itHead)
            ->patch(route('it-head.tickets.reject', $ticketForReject), [
                'rejection_reason' => 'Perlu revisi ruang lingkup terlebih dahulu.',
                'redirect_to' => 'detail',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('it-head.monitoring.show', $ticketForReject));

        $ticketForReject->refresh();
        $this->assertSame(Ticket::STATUS_REJECTED_IT_HEAD, $ticketForReject->status);
        $this->assertSame('Perlu revisi ruang lingkup terlebih dahulu.', $ticketForReject->rejection_reason);
    }
}
