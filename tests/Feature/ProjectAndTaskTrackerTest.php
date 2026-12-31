<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectAndTaskTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_admin_can_crud_projects_and_tasks(): void
    {
        $projectAdmin = User::factory()->projectAdmin()->create();
        $staff = User::factory()->create();

        $this->actingAs($projectAdmin)->get(route('projects.create'))->assertOk();

        $this->actingAs($projectAdmin)
            ->post(route('projects.store'), [
                'name' => 'Sistem Inventori Gudang',
                'client_name' => 'PT Maju Bersama',
                'description' => 'Integrasi stok gudang pusat.',
                'status' => ProjectStatus::InProgress->value,
                'deadline' => now()->addDays(14)->toDateString(),
            ])
            ->assertRedirect();

        $project = Project::query()->where('name', 'Sistem Inventori Gudang')->firstOrFail();
        $this->assertSame($projectAdmin->id, $project->created_by);
        $this->actingAs($projectAdmin)->get(route('projects.edit', $project))->assertOk();
        $this->actingAs($projectAdmin)->get(route('projects.show', $project))->assertOk();

        $this->actingAs($projectAdmin)
            ->post(route('tasks.store'), [
                'project_id' => $project->id,
                'assigned_to' => $staff->id,
                'title' => 'Setup API Endpoint',
                'description' => 'Validasi payload request.',
                'priority' => TaskPriority::High->value,
                'status' => TaskStatus::Todo->value,
                'due_date' => now()->addDays(5)->toDateString(),
            ])
            ->assertRedirect(route('tasks.index'));

        $task = Task::query()->where('title', 'Setup API Endpoint')->firstOrFail();
        $this->assertSame($staff->id, $task->assigned_to);
        $this->assertNull($task->completed_at);
        $this->actingAs($projectAdmin)->get(route('tasks.edit', $task))->assertOk();

        $this->actingAs($projectAdmin)
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_staff_can_view_projects_and_tasks_but_cannot_manage_them(): void
    {
        $projectAdmin = User::factory()->projectAdmin()->create();
        $staff = User::factory()->create();
        $project = Project::factory()->create(['created_by' => $projectAdmin->id]);
        $task = Task::factory()->create(['project_id' => $project->id, 'assigned_to' => $staff->id]);

        $this->actingAs($staff)->get(route('projects.index'))->assertOk();
        $this->actingAs($staff)->get(route('projects.show', $project))->assertOk();
        $this->actingAs($staff)->get(route('tasks.index'))->assertOk();

        $this->actingAs($staff)->get(route('projects.create'))->assertForbidden();
        $this->actingAs($staff)->post(route('projects.store'), [
            'name' => 'Unauthorized',
            'status' => ProjectStatus::Planning->value,
        ])->assertForbidden();
        $this->actingAs($staff)->get(route('projects.edit', $project))->assertForbidden();
        $this->actingAs($staff)->delete(route('projects.destroy', $project))->assertForbidden();

        $this->actingAs($staff)->get(route('tasks.create'))->assertForbidden();
        $this->actingAs($staff)->get(route('tasks.edit', $task))->assertForbidden();
        $this->actingAs($staff)->delete(route('tasks.destroy', $task))->assertForbidden();
    }

    public function test_staff_can_update_status_only_on_own_assigned_tasks_and_completed_at_syncs(): void
    {
        $staffOne = User::factory()->create();
        $staffTwo = User::factory()->create();
        $project = Project::factory()->create();

        $ownTask = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $staffOne->id,
            'status' => TaskStatus::Todo,
        ]);

        $otherTask = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $staffTwo->id,
            'status' => TaskStatus::Todo,
        ]);

        $this->actingAs($staffOne)
            ->patch(route('tasks.update-status', $ownTask), [
                'status' => TaskStatus::Done->value,
            ])
            ->assertRedirect();

        $ownTask->refresh();
        $this->assertSame(TaskStatus::Done, $ownTask->status);
        $this->assertNotNull($ownTask->completed_at);

        $this->actingAs($staffOne)
            ->patch(route('tasks.update-status', $ownTask), [
                'status' => TaskStatus::InProgress->value,
            ])
            ->assertRedirect();

        $ownTask->refresh();
        $this->assertSame(TaskStatus::InProgress, $ownTask->status);
        $this->assertNull($ownTask->completed_at);

        $this->actingAs($staffOne)
            ->patch(route('tasks.update-status', $otherTask), [
                'status' => TaskStatus::Done->value,
            ])
            ->assertForbidden();
    }

    public function test_super_admin_and_inactive_users_cannot_be_assigned_tasks(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['name' => 'Root Super Admin']);
        $projectAdmin = User::factory()->projectAdmin()->create();
        $inactiveStaff = User::factory()->inactive()->create();
        $project = Project::factory()->create();

        $this->actingAs($projectAdmin)
            ->get(route('tasks.create'))
            ->assertOk()
            ->assertDontSee('Root Super Admin');

        $this->actingAs($projectAdmin)
            ->post(route('tasks.store'), [
                'project_id' => $project->id,
                'assigned_to' => $superAdmin->id,
                'title' => 'Attempt assign to Super Admin',
                'priority' => TaskPriority::Medium->value,
                'status' => TaskStatus::Todo->value,
            ])
            ->assertSessionHasErrors('assigned_to');

        $this->actingAs($projectAdmin)
            ->post(route('tasks.store'), [
                'project_id' => $project->id,
                'assigned_to' => $inactiveStaff->id,
                'title' => 'Attempt assign to inactive Staff',
                'priority' => TaskPriority::Medium->value,
                'status' => TaskStatus::Todo->value,
            ])
            ->assertSessionHasErrors('assigned_to');
    }

    public function test_project_cannot_be_completed_with_incomplete_tasks_and_reopens_if_task_reopened(): void
    {
        $projectAdmin = User::factory()->projectAdmin()->create();
        $project = Project::factory()->create(['status' => ProjectStatus::InProgress]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'status' => TaskStatus::InProgress,
        ]);

        $this->actingAs($projectAdmin)
            ->from(route('projects.edit', $project))
            ->put(route('projects.update', $project), [
                'name' => $project->name,
                'status' => ProjectStatus::Completed->value,
            ])
            ->assertRedirect(route('projects.edit', $project))
            ->assertSessionHasErrors('status');

        $this->assertSame(ProjectStatus::InProgress, $project->fresh()->status);

        $task->update(['status' => TaskStatus::Done]);

        $this->actingAs($projectAdmin)
            ->put(route('projects.update', $project), [
                'name' => $project->name,
                'status' => ProjectStatus::Completed->value,
            ])
            ->assertRedirect(route('projects.show', $project));

        $this->assertSame(ProjectStatus::Completed, $project->fresh()->status);

        $task->update(['status' => TaskStatus::InProgress]);

        $this->assertSame(ProjectStatus::InProgress, $project->fresh()->status);
    }

    public function test_database_seeder_populates_distinct_users_projects_and_tasks(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(12, User::query()->count());
        $this->assertGreaterThanOrEqual(8, Project::query()->count());
        $this->assertGreaterThanOrEqual(25, Task::query()->count());

        $this->post(route('login.store'), [
            'email' => 'superadmin@dot.co.id',
            'password' => 'SAdm-APwo8G!',
        ])->assertRedirect(route('dashboard'));
    }
}
