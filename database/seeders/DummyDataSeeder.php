<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Generate realistic Indonesian dummy users, projects, and tasks via Eloquent Factories & Faker.
     */
    public function run(): void
    {
        $primaryPm = User::query()->where('email', 'projectadmin@dot.co.id')->first()
            ?? User::factory()->projectAdmin()->withRandomPassword()->create();

        $primaryStaff = User::query()->where('email', 'staff@dot.co.id')->first()
            ?? User::factory()->withRandomPassword()->create();

        // 1. Generate additional dummy users via UserFactory + Faker (id_ID) with unique random passwords
        $extraPm = User::factory()
            ->projectAdmin()
            ->withRandomPassword()
            ->create();

        $extraActiveStaff = User::factory()
            ->count(6)
            ->withRandomPassword()
            ->create();

        // Inactive dummy users so the "Nonaktif" filter tab in User Management has realistic data
        User::factory()
            ->count(2)
            ->inactive()
            ->withRandomPassword()
            ->create();

        $assignableStaff = User::query()
            ->where('is_active', true)
            ->where('role', UserRole::Staff->value)
            ->get();

        $projectManagers = collect([$primaryPm, $extraPm]);

        // 2. Seed flagship project directly connected to primary demo accounts
        $flagshipProject = Project::updateOrCreate(
            ['name' => 'Revamp Portal Backoffice Logistik'],
            [
                'client_name' => 'PT Nusantara Logistik',
                'description' => 'Pembaruan modul manajemen pengiriman, pelacakan armada, dan pelaporan operasional harian.',
                'status' => ProjectStatus::InProgress,
                'deadline' => now()->addDays(21)->toDateString(),
                'created_by' => $primaryPm->id,
            ],
        );

        Task::updateOrCreate(
            ['project_id' => $flagshipProject->id, 'title' => 'Desain skema database modul pengiriman'],
            [
                'assigned_to' => $primaryStaff->id,
                'created_by' => $primaryPm->id,
                'description' => 'Menyusun struktur relasi tabel manifest, kurir, dan riwayat status paket.',
                'priority' => TaskPriority::High,
                'status' => TaskStatus::Done,
                'due_date' => now()->subDays(2)->toDateString(),
                'completed_at' => now()->subDay(),
            ],
        );

        Task::updateOrCreate(
            ['project_id' => $flagshipProject->id, 'title' => 'Implementasi endpoint validasi manifest barang'],
            [
                'assigned_to' => $primaryStaff->id,
                'created_by' => $primaryPm->id,
                'description' => 'Membuat FormRequest, Policy otorisasi gudang, dan pengujian PHPUnit.',
                'priority' => TaskPriority::High,
                'status' => TaskStatus::InProgress,
                'due_date' => now()->addDays(4)->toDateString(),
            ],
        );

        Task::updateOrCreate(
            ['project_id' => $flagshipProject->id, 'title' => 'Optimasi query laporan rekap bulanan'],
            [
                'assigned_to' => $extraActiveStaff->first()->id,
                'created_by' => $primaryPm->id,
                'description' => 'Menambahkan index komposit pada kolom tanggal transaksi dan menghindari N+1 query.',
                'priority' => TaskPriority::Medium,
                'status' => TaskStatus::Todo,
                'due_date' => now()->addDays(9)->toDateString(),
            ],
        );

        // 3. Generate Faker In-Progress Projects with mixed Task states
        Project::factory()
            ->count(3)
            ->inProgress()
            ->recycle($projectManagers)
            ->create()
            ->each(function (Project $project) use ($assignableStaff, $primaryStaff): void {
                Task::factory()
                    ->done()
                    ->create([
                        'project_id' => $project->id,
                        'created_by' => $project->created_by,
                        'assigned_to' => $assignableStaff->random()->id,
                    ]);

                Task::factory()
                    ->inProgress()
                    ->create([
                        'project_id' => $project->id,
                        'created_by' => $project->created_by,
                        'assigned_to' => $primaryStaff->id,
                    ]);

                Task::factory()
                    ->count(2)
                    ->todo()
                    ->create([
                        'project_id' => $project->id,
                        'created_by' => $project->created_by,
                        'assigned_to' => fn () => $assignableStaff->random()->id,
                    ]);
            });

        // 4. Generate Faker Planning Projects with Todo tasks
        Project::factory()
            ->count(2)
            ->planning()
            ->recycle($projectManagers)
            ->create()
            ->each(function (Project $project) use ($assignableStaff): void {
                Task::factory()
                    ->count(3)
                    ->todo()
                    ->create([
                        'project_id' => $project->id,
                        'created_by' => $project->created_by,
                        'assigned_to' => fn () => $assignableStaff->random()->id,
                    ]);
            });

        // 5. Generate Faker Completed Projects (strictly all tasks Done to satisfy domain invariant)
        Project::factory()
            ->count(2)
            ->completed()
            ->recycle($projectManagers)
            ->create()
            ->each(function (Project $project) use ($assignableStaff): void {
                Task::factory()
                    ->count(3)
                    ->done()
                    ->create([
                        'project_id' => $project->id,
                        'created_by' => $project->created_by,
                        'assigned_to' => fn () => $assignableStaff->random()->id,
                    ]);
            });
    }
}
