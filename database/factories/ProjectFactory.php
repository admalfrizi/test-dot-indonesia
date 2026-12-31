<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @var list<array{name: string, description: string}>
     */
    private const TEMPLATES = [
        [
            'name' => 'Sistem Manajemen Gudang & Distribusi',
            'description' => 'Digitalisasi pencatatan stok masuk-keluar, mutasi antar cabang, dan pelaporan inventori real-time.',
        ],
        [
            'name' => 'Portal Layanan Pelanggan B2B',
            'description' => 'Pengembangan portal pemesanan mandiri, pelacakan faktur tagihan, dan tiket dukungan teknis mitra.',
        ],
        [
            'name' => 'Integrasi Payment Gateway & Rekonsiliasi',
            'description' => 'Otomatisasi verifikasi pembayaran virtual account, QRIS, serta pencocokan mutasi laporan keuangan.',
        ],
        [
            'name' => 'Aplikasi Presensi & Evaluasi Kinerja SDM',
            'description' => 'Pembuatan modul rekap kehadiran karyawan, pengajuan cuti berjenjang, dan penilaian KPI kuartalan.',
        ],
        [
            'name' => 'Dashboard Analitik Penjualan Regional',
            'description' => 'Agregasi data transaksi harian dari seluruh cabang untuk visualisasi performa target bulanan.',
        ],
        [
            'name' => 'Migrasi Infrastruktur Microservices API',
            'description' => 'Pemecahan modul autentikasi dan notifikasi menjadi layanan terpisah berbasis container Docker.',
        ],
        [
            'name' => 'Sistem E-Procurement Vendor Internal',
            'description' => 'Pengelolaan pengajuan pembelian barang operasional, seleksi penawaran vendor, dan persetujuan PO.',
        ],
        [
            'name' => 'Audit Keamanan & Hardening Server Produksi',
            'description' => 'Peninjauan kontrol akses role, pembatasan rate-limit endpoint publik, serta otomasi backup database.',
        ],
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $template = fake()->randomElement(self::TEMPLATES);
        $suffix = fake()->optional(0.35)->numerify('Fase #');

        return [
            'name' => trim($template['name'].' '.($suffix ?? '')),
            'client_name' => fake()->company(),
            'description' => $template['description'],
            'status' => ProjectStatus::InProgress,
            'deadline' => fake()->dateTimeBetween('+5 days', '+60 days')->format('Y-m-d'),
            'created_by' => User::factory()->projectAdmin(),
        ];
    }

    public function planning(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Planning,
            'deadline' => fake()->dateTimeBetween('+20 days', '+75 days')->format('Y-m-d'),
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::InProgress,
            'deadline' => fake()->dateTimeBetween('+5 days', '+35 days')->format('Y-m-d'),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProjectStatus::Completed,
            'deadline' => fake()->dateTimeBetween('-20 days', '-2 days')->format('Y-m-d'),
        ]);
    }
}
