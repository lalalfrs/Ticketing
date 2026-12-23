<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use PDOException;
use Tests\TestCase;

class DatabaseWarningHandlingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(function (): void {
            Route::get('/_test/db-schema-error', function () {
                return DB::select('SELECT missing_col_xyz FROM non_existent_table_xyz');
            });

            Route::get('/_test/db-connection-error', function () {
                throw new PDOException(
                    'SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it',
                    2002
                );
            });

            Route::post('/_test/db-conflict-error', function () {
                User::factory()->create(['username' => 'duplikat_uji', 'email' => 'dup@ticketing.test']);

                DB::table('users')->insert([
                    'name' => 'Duplikat',
                    'username' => 'duplikat_uji',
                    'email' => 'dup@ticketing.test',
                    'role' => User::ROLE_STAFF,
                    'password' => 'hashed',
                ]);

                return redirect('/');
            });
        });
    }

    public function test_missing_table_or_column_renders_friendly_database_warning_page_without_leaking_sql_even_in_debug_mode(): void
    {
        config(['app.debug' => true]);

        $this->get('/_test/db-schema-error')
            ->assertStatus(503)
            ->assertSee('data-database-warning="DB-SCHEMA"', false)
            ->assertSee('Pembaruan Struktur Database Diperlukan')
            ->assertSee('php artisan migrate')
            ->assertDontSee('Illuminate\\Database\\QueryException')
            ->assertDontSee('non_existent_table_xyz')
            ->assertDontSee('SQLSTATE');
    }

    public function test_database_connection_refused_renders_connection_warning_page_without_database_dependency(): void
    {
        config(['app.debug' => true]);

        $this->get('/_test/db-connection-error')
            ->assertStatus(503)
            ->assertSee('data-database-warning="DB-CONNECTION"', false)
            ->assertSee('Layanan Database Belum Tersambung')
            ->assertDontSee('PDOException')
            ->assertDontSee('actively refused');
    }

    public function test_unsafe_form_submission_with_constraint_conflict_flashes_warning_banner_back_to_referer(): void
    {
        config(['app.debug' => true]);

        $response = $this->from('/login')->post('/_test/db-conflict-error', [
            'login' => 'staff',
            'password' => 'rahasia123',
        ]);

        $response
            ->assertRedirect('/login')
            ->assertSessionHas('db_warning');

        $this->assertNull(session('_old_input.password'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('data-database-warning-banner="DB-CONFLICT"', false)
            ->assertSee('Data Belum Dapat Disimpan')
            ->assertDontSee('duplikat_uji')
            ->assertDontSee('SQLSTATE');
    }

    public function test_json_requests_receive_structured_database_warning_payload_without_sql_leak(): void
    {
        config(['app.debug' => true]);

        $response = $this->getJson('/_test/db-schema-error');

        $response
            ->assertStatus(503)
            ->assertJsonPath('status', 'warning')
            ->assertJsonPath('code', 'DB-SCHEMA')
            ->assertJsonPath('title', 'Pembaruan Struktur Database Diperlukan');

        $this->assertStringNotContainsString('non_existent_table_xyz', $response->getContent());
    }

    public function test_login_and_dashboard_survive_missing_optional_activity_log_columns_and_notification_read_table(): void
    {
        $staff = User::factory()->create([
            'name' => 'Staff Uji',
            'username' => 'staff_uji',
            'role' => User::ROLE_STAFF,
        ]);

        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->dropIndex(['route_name']);
            $table->dropColumn(['method', 'route_name', 'path', 'description']);
        });
        Schema::dropIfExists('ticket_notification_reads');

        $this->post('/login', [
            'login' => 'staff_uji',
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($staff);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $staff->id,
            'action' => ActivityLog::ACTION_LOGIN,
        ]);

        $this->get('/dashboard')->assertOk();
    }
}
