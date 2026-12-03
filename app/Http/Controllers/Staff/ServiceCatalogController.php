<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public function index(): View
    {
        return view('staff.service-catalog.index', [
            'services' => self::availableServices(),
        ]);
    }

    /**
     * @return list<array{name: string, category: string, description: string}>
     */
    public static function availableServices(): array
    {
        return [
            [
                'name' => 'Perbaikan Perangkat Keras',
                'category' => 'Hardware',
                'description' => 'Permintaan perbaikan komputer, laptop, printer, atau perangkat kerja kantor.',
            ],
            [
                'name' => 'Instalasi & Dukungan Aplikasi',
                'category' => 'Software',
                'description' => 'Permintaan instalasi perangkat lunak resmi, pembaruan aplikasi, atau perbaikan kendala sistem.',
            ],
            [
                'name' => 'Akses Akun & Jaringan',
                'category' => 'Jaringan & Akun',
                'description' => 'Permintaan reset akses internal, kendala Wi-Fi atau LAN, serta hak akses folder kerja.',
            ],
            [
                'name' => 'Pemeliharaan & Konsultasi IT',
                'category' => 'Operasional IT',
                'description' => 'Permintaan pengecekan perangkat berkala atau konsultasi kebutuhan teknis tim.',
            ],
        ];
    }
}
