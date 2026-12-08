<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_detail_page_displays_authenticated_user_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Staff Ticketing',
            'username' => 'staff',
            'email' => 'staff@ticketing.test',
        ]);

        $this->get('/profile/detail')->assertRedirect('/login');

        $response = $this
            ->actingAs($user)
            ->get('/profile/detail');

        $response
            ->assertOk()
            ->assertSee('Detail Profil Pengguna')
            ->assertSee('Staff Ticketing')
            ->assertSee('staff@ticketing.test')
            ->assertSee('Staf Ticketing & Akademik')
            ->assertSee('ID-STAFF');
    }

    public function test_profile_sessions_endpoint_returns_active_sessions_json(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->getJson('/profile/sessions');

        $response
            ->assertOk()
            ->assertJsonStructure(['sessions']);
    }

    public function test_top_right_dropdown_links_to_profile_detail_and_sidebar_hides_scrollbar(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee(route('profile.show'), false)
            ->assertSee('Detail Profil')
            ->assertSee('scrollbar-none', false);
    }

    public function test_admin_sidebar_displays_ticketing_feature_items(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@ticketing.test',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Ticket Tracking')
            ->assertSee('Activity Logs')
            ->assertSee('History Ticket')
            ->assertSee('Notifikasi');

        preg_match('/<nav aria-label="Daftar fitur ERP".*?<\/nav>/s', $response->getContent(), $sidebarMatch);

        $this->assertNotEmpty($sidebarMatch);
        $this->assertStringNotContainsString('Jadwal Perkuliahan', $sidebarMatch[0]);
        $this->assertStringNotContainsString('Generate Laporan BKD', $sidebarMatch[0]);
    }

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_username_can_be_updated(): void
    {
        $user = User::factory()->create([
            'username' => 'pengguna_lama',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Nama Baru',
                'username' => 'pengguna_baru',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('pengguna_baru', $user->username);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
