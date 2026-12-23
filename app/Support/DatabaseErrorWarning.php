<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use PDOException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class DatabaseErrorWarning
{
    public static function extractDatabaseException(Throwable $exception): QueryException|PDOException|null
    {
        $current = $exception;
        $depth = 0;

        while ($current !== null && $depth < 8) {
            if ($current instanceof QueryException || $current instanceof PDOException) {
                return $current;
            }

            $current = $current->getPrevious();
            $depth++;
        }

        return null;
    }

    /**
     * @return array{code: string, category: string, title: string, summary: string, hint: string, status: int, can_flash_redirect: bool}
     */
    public static function classify(QueryException|PDOException $exception): array
    {
        $errorInfo = $exception->errorInfo ?? [];
        $sqlState = (string) ($errorInfo[0] ?? $exception->getCode());
        $driverCode = (string) ($errorInfo[1] ?? '');
        $lowerMessage = strtolower($exception->getMessage());

        if (
            in_array($driverCode, ['2002', '2006', '1044', '1045', '1049'], true)
            || in_array($sqlState, ['08001', '08004', '08006', '2002'], true)
            || str_contains($lowerMessage, 'actively refused')
            || str_contains($lowerMessage, 'connection refused')
            || str_contains($lowerMessage, 'access denied for user')
            || str_contains($lowerMessage, 'unknown database')
            || str_contains($lowerMessage, 'server has gone away')
            || str_contains($lowerMessage, 'could not find driver')
        ) {
            return [
                'code' => 'DB-CONNECTION',
                'category' => 'Koneksi Database',
                'title' => 'Layanan Database Belum Tersambung',
                'summary' => 'Portal ERP belum dapat terhubung ke server database saat ini.',
                'hint' => 'Pastikan layanan MySQL (misalnya pada Laragon) sudah dijalankan dan konfigurasi database aktif, lalu muat ulang halaman.',
                'status' => 503,
                'can_flash_redirect' => false,
            ];
        }

        if (
            in_array($sqlState, ['42S02', '42S22', '42P01', '42703'], true)
            || in_array($driverCode, ['1146', '1054'], true)
            || str_contains($lowerMessage, 'base table or view not found')
            || str_contains($lowerMessage, 'unknown column')
            || str_contains($lowerMessage, 'no such table')
            || str_contains($lowerMessage, 'no such column')
        ) {
            return [
                'code' => 'DB-SCHEMA',
                'category' => 'Sinkronisasi Struktur Database',
                'title' => 'Pembaruan Struktur Database Diperlukan',
                'summary' => 'Terdapat pembaruan tabel atau kolom yang belum disinkronkan pada database.',
                'hint' => 'Jalankan perintah php artisan migrate pada server proyek untuk menyelaraskan struktur tabel terbaru, lalu muat ulang halaman.',
                'status' => 503,
                'can_flash_redirect' => false,
            ];
        }

        if (
            in_array($sqlState, ['23000', '23505', '23503', '22001', '22003'], true)
            || in_array($driverCode, ['1062', '1451', '1452', '1048', '1264', '1406'], true)
            || str_contains($lowerMessage, 'duplicate entry')
            || str_contains($lowerMessage, 'unique constraint failed')
            || str_contains($lowerMessage, 'foreign key constraint')
            || str_contains($lowerMessage, 'not null constraint failed')
            || str_contains($lowerMessage, 'data too long')
        ) {
            return [
                'code' => 'DB-CONFLICT',
                'category' => 'Validasi Penyimpanan Data',
                'title' => 'Data Belum Dapat Disimpan',
                'summary' => 'Permintaan belum dapat diproses karena terdapat duplikasi data, nilai melebihi batas kolom, atau keterkaitan data yang masih aktif.',
                'hint' => 'Periksa kembali isian formulir Anda dan pastikan tidak ada data ganda sebelum mencoba kembali.',
                'status' => 409,
                'can_flash_redirect' => true,
            ];
        }

        return [
            'code' => 'DB-QUERY',
            'category' => 'Peringatan Layanan Database',
            'title' => 'Terjadi Kendala Pemrosesan Database',
            'summary' => 'Permintaan Anda belum dapat diselesaikan karena terjadi gangguan sementara saat mengakses database.',
            'hint' => 'Silakan muat ulang halaman atau ulangi tindakan Anda beberapa saat lagi. Bila peringatan berlanjut, hubungi administrator sistem.',
            'status' => 500,
            'can_flash_redirect' => true,
        ];
    }

    public static function render(Throwable $exception, Request $request): ?Response
    {
        $dbException = self::extractDatabaseException($exception);

        if ($dbException === null) {
            return null;
        }

        $details = self::classify($dbException);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'warning',
                'code' => $details['code'],
                'category' => $details['category'],
                'title' => $details['title'],
                'message' => $details['summary'].' '.$details['hint'],
            ], $details['status']);
        }

        $safeReferer = self::resolveSafeReferer($request);

        if ($details['can_flash_redirect'] && ! $request->isMethodSafe() && $safeReferer !== null && $request->hasSession()) {
            try {
                return redirect()
                    ->to($safeReferer)
                    ->withInput($request->except(['password', 'password_confirmation', 'current_password', '_token']))
                    ->with('db_warning', [
                        'code' => $details['code'],
                        'title' => $details['title'],
                        'message' => $details['summary'].' '.$details['hint'],
                    ]);
            } catch (Throwable) {
                // Fall back to the zero-database warning page when session persistence is unavailable.
            }
        }

        $homeUrl = url('/');
        $retryUrl = $request->isMethodSafe()
            ? $request->fullUrl()
            : ($safeReferer ?? $homeUrl);

        return response()->view('errors.database-warning', [
            'warning' => $details,
            'retryUrl' => $retryUrl,
            'backUrl' => $safeReferer,
            'homeUrl' => $homeUrl,
            'isSafeMethod' => $request->isMethodSafe(),
            'occurredAt' => now()->locale('id')->translatedFormat('d M Y, H:i:s'),
        ], $details['status']);
    }

    private static function resolveSafeReferer(Request $request): ?string
    {
        $referer = trim((string) $request->headers->get('referer', ''));

        if ($referer === '') {
            return null;
        }

        $refererHost = parse_url($referer, PHP_URL_HOST);

        if (is_string($refererHost) && $refererHost !== '' && strcasecmp($refererHost, $request->getHost()) !== 0) {
            return null;
        }

        return $referer;
    }
}
