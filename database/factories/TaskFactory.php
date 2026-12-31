<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @var list<array{title: string, description: string}>
     */
    private const TASK_TEMPLATES = [
        [
            'title' => 'Perancangan skema migrasi dan relasi foreign key',
            'description' => 'Memastikan tipe data, constraint referensial, dan indexing kolom pencarian sudah optimal di PostgreSQL.',
        ],
        [
            'title' => 'Implementasi validasi input menggunakan FormRequest',
            'description' => 'Menyusun aturan validasi server-side beserta pesan kesalahan bahasa Indonesia yang konsisten.',
        ],
        [
            'title' => 'Pembuatan aturan otorisasi Policy antar role pengguna',
            'description' => 'Memverifikasi pembatasan akses endpoint agar sesuai dengan matriks peran operasional.',
        ],
        [
            'title' => 'Optimasi eager loading untuk mencegah N+1 query',
            'description' => 'Menambahkan klausa with dan withCount pada query daftar data utama serta halaman ringkasan.',
        ],
        [
            'title' => 'Penyusunan pengujian otomatis Feature Test PHPUnit',
            'description' => 'Menguji skenario positif, penolakan akses 403, dan validasi aturan bisnis pada modul terkait.',
        ],
        [
            'title' => 'Integrasi komponen tabel responsif dan filter pencarian',
            'description' => 'Menyesuaikan tampilan tabel agar tetap terbaca rapi pada layar desktop maupun perangkat mobile.',
        ],
        [
            'title' => 'Penanganan pembatasan percobaan login dan keamanan sesi',
            'description' => 'Menguji mekanisme rate limiter, regenerasi session ID, serta pencabutan sesi akun nonaktif.',
        ],
        [
            'title' => 'Konfigurasi container Docker Compose dan healthcheck DB',
            'description' => 'Memastikan layanan PHP-FPM, Nginx, PostgreSQL, dan Node Vite berjalan stabil di lingkungan lokal.',
        ],
        [
            'title' => 'Penulisan dokumentasi teknis dan panduan deployment',
            'description' => 'Merangkum arsitektur sistem, alur instalasi Docker, serta daftar kredensial pengujian.',
        ],
        [
            'title' => 'Pengujian UAT alur perubahan status pengerjaan',
            'description' => 'Memastikan sinkronisasi waktu selesai tugas dan penguncian status proyek berjalan sesuai aturan.',
        ],
        [
            'title' => 'Standardisasi gaya penulisan kode dengan Laravel Pint',
            'description' => 'Merapikan format seluruh kelas controller, model, seeder, dan file pengujian sesuai standar PSR-12.',
        ],
        [
            'title' => 'Audit query laporan rekapitulasi progres mingguan',
            'description' => 'Memeriksa ketepatan agregasi jumlah tugas selesai dibandingkan total beban kerja proyek.',
        ],
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $template = fake()->randomElement(self::TASK_TEMPLATES);

        return [
            'project_id' => Project::factory(),
            'assigned_to' => User::factory(),
            'created_by' => User::factory()->projectAdmin(),
            'title' => $template['title'],
            'description' => $template['description'],
            'priority' => fake()->randomElement(TaskPriority::cases()),
            'status' => TaskStatus::Todo,
            'due_date' => fake()->dateTimeBetween('+2 days', '+25 days')->format('Y-m-d'),
        ];
    }

    public function todo(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Todo,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::InProgress,
            'due_date' => fake()->dateTimeBetween('+1 day', '+10 days')->format('Y-m-d'),
        ]);
    }

    public function done(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Done,
            'due_date' => fake()->dateTimeBetween('-14 days', '-1 day')->format('Y-m-d'),
            'completed_at' => fake()->dateTimeBetween('-10 days', 'now'),
        ]);
    }
}
