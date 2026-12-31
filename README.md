# Internal Project & Task Tracker — Admin Panel

Aplikasi **Admin Panel Internal Project & Task Tracker** berbasis **Laravel 13**, **PHP 8.6**, **PostgreSQL 19**, **Nginx**, dan **Tailwind CSS v4 (Vite)** yang berjalan sepenuhnya di atas **Docker Compose**.

## Tech Stack

- **Backend:** PHP 8.6 (`php:fpm-alpine`) & Laravel 13.x
- **Database:** PostgreSQL 19 (`postgres:latest`) — penyimpanan entity relasional serta sesi aktif (`SESSION_DRIVER=database`)
- **Web Server:** Nginx (`nginx:latest`)
- **Frontend:** Blade + Tailwind CSS v4 + Vite 8 (`node:alpine`)
- **Testing & Code Quality:** PHPUnit 12 & Laravel Pint

---

## Arsitektur Role-Based Access Control (3-Tier RBAC)

Sistem memisahkan wewenang secara tegas menjadi tiga level peran (`App\Enums\UserRole`):

| Modul / Fitur | `Super Admin` (`super_admin`) | `Admin Project` (`project_admin`) | `Staff` (`staff`) |
| :--- | :---: | :---: | :---: |
| **Manajemen User** (`/admin/users`) | Full CRUD + Toggle Aktif | Tertutup (`403`) | Tertutup (`403`) |
| **Proyek** (`/projects`) | Full CRUD | Full CRUD | Hanya Lihat |
| **Tugas** (`/tasks`) | Full CRUD & Assign | Full CRUD & Assign | Lihat & Update Status tugas miliknya |
| **Dashboard** (`/dashboard`) | Ringkasan global | Ringkasan proyek & tugas | Ringkasan & tugas aktif pribadi |

### Aturan Bisnis Utama
1. **Proteksi Status User Aktif (`is_active`):** Hanya akun dengan `is_active = true` yang dapat login. Jika akun dinonaktifkan saat sesi berjalan, middleware `EnsureUserIsActive` otomatis mengakhiri sesi pada request berikutnya.
2. **Isolasi `Super Admin`:** Area `/admin/users` hanya tampil dan dapat diakses oleh `Super Admin`. Akun `Super Admin` juga dikecualikan dari daftar penugasan tugas operasional (`assigned_to`).
3. **Sinkronisasi Waktu Penyelesaian Tugas:** Perubahan status tugas ke `Selesai (done)` otomatis mencatat `completed_at`, dan mengosongkannya kembali bila status dikembalikan ke belum selesai.
4. **Guardrail Penyelesaian Proyek:** Proyek tidak dapat ditandai `Selesai (completed)` selama masih ada tugas yang belum selesai, dan otomatis kembali ke status `Berjalan (in_progress)` apabila ada tugas yang dibuka kembali.

---

## Cara Menjalankan Proyek (Docker)

1. Salin file `.env.example` ke `.env` dan isi nilai `DB_PASSWORD`:
   ```bash
   cp .env.example .env
   ```
2. Jalankan seluruh container (`app`, `nginx`, `db`, `node`):
   ```bash
   docker compose up -d --build
   ```
3. Generate `APP_KEY` (bila belum terisi) serta jalankan migrasi dan seeder (termasuk data dummy Faker):
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```
4. Build aset produksi Vite (opsional bila container `node` HMR dihentikan):
   ```bash
   docker compose exec node npm run build
   ```
5. Akses aplikasi melalui browser di **`http://localhost:8000`**.

---

## Akun Pengujian Utama (Seeder)

Setiap akun utama menggunakan kata sandi unik tersendiri (didefinisikan di `Database\Seeders\AdminUserSeeder`):

| Peran | Nama | Email | Kata Sandi |
| :--- | :--- | :--- | :--- |
| **Super Admin** | Super Administrator | `superadmin@dot.co.id` | `SAdm-APwo8G!` |
| **Admin Project** | Raka Pratama | `projectadmin@dot.co.id` | `PAdm-4EZPLw!` |
| **Staff 1** | Nadia Putri | `staff@dot.co.id` | `Stf1-Fp7eNk!` |
| **Staff 2** | Dimas Saputra | `staff2@dot.co.id` | `Stf2-heLTtE!` |

---

## Dummy Data & Faker (`id_ID`)

Proyek ini menggunakan **Eloquent Factories** (`UserFactory`, `ProjectFactory`, `TaskFactory`) dengan konfigurasi lokal Indonesia (`APP_FAKER_LOCALE=id_ID`) melalui `Database\Seeders\DummyDataSeeder`:

- Menghasilkan pengguna tambahan (`Admin Project`, `Staff` aktif, serta contoh akun `Nonaktif`) di mana **setiap akun dummy memiliki password acak unik** (`Str::password(12)`).
- Menghasilkan proyek klien B2B dengan variasi status (`Perencanaan`, `Berjalan`, `Selesai`) beserta puluhan tugas lintas prioritas yang mematuhi seluruh aturan bisnis.

Perintah terkait pengelolaan data dummy:

```bash
# Reset seluruh tabel dan isi ulang akun utama + dummy data Faker dari awal
docker compose exec app php artisan migrate:fresh --seed

# Menambah batch data dummy baru tanpa menghapus data yang sudah ada
docker compose exec app php artisan db:seed --class=DummyDataSeeder
```

---

## Menjalankan Pengujian & Pemeriksaan Kode

```bash
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint --test
```
