<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\UserRole;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Requests\Task\UpdateTaskStatusRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Task::class);

        /** @var User $user */
        $user = $request->user();

        $defaultScope = $user->canManageProjects() ? 'all' : 'mine';
        $scope = $request->string('scope', $defaultScope)->toString();
        if (! in_array($scope, ['all', 'mine'], true)) {
            $scope = $defaultScope;
        }

        $status = $request->string('status', 'all')->toString();
        if (! in_array($status, array_column(TaskStatus::cases(), 'value'), true)) {
            $status = 'all';
        }

        $priority = $request->string('priority', 'all')->toString();
        if (! in_array($priority, array_column(TaskPriority::cases(), 'value'), true)) {
            $priority = 'all';
        }

        $projectId = $request->integer('project_id');
        $search = trim($request->string('q')->toString());

        $query = Task::query()->with(['project', 'assignee']);

        if ($scope === 'mine') {
            $query->where('assigned_to', $user->id);
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($priority !== 'all') {
            $query->where('priority', $priority);
        }

        if ($projectId > 0) {
            $query->where('project_id', $projectId);
        }

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search), '%_\\');
            $query->whereRaw('LOWER(title) LIKE ?', ["%{$escaped}%"]);
        }

        $tasks = $query
            ->orderByRaw('due_date IS NULL ASC')
            ->orderBy('due_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.tasks.index', [
            'tasks' => $tasks,
            'projects' => Project::query()->orderBy('name')->get(['id', 'name']),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'currentScope' => $scope,
            'currentStatus' => $status,
            'currentPriority' => $priority,
            'currentProjectId' => $projectId,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Task::class);

        return view('admin.tasks.create', [
            'projects' => Project::query()->orderBy('name')->get(['id', 'name']),
            'assignees' => $this->assignableUsers(),
            'priorities' => TaskPriority::cases(),
            'statuses' => TaskStatus::cases(),
            'selectedProjectId' => $request->integer('project_id') ?: null,
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = Task::query()->create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        if ($request->boolean('redirect_to_project')) {
            return redirect()
                ->route('projects.show', $task->project_id)
                ->with('success', "Tugas {$task->title} berhasil ditambahkan ke proyek.");
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', "Tugas {$task->title} berhasil dibuat.");
    }

    public function edit(Task $task): View
    {
        Gate::authorize('update', $task);

        return view('admin.tasks.edit', [
            'task' => $task,
            'projects' => Project::query()->orderBy('name')->get(['id', 'name']),
            'assignees' => $this->assignableUsers(),
            'priorities' => TaskPriority::cases(),
            'statuses' => TaskStatus::cases(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', "Tugas {$task->title} berhasil diperbarui.");
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): RedirectResponse
    {
        $task->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with('success', "Status pengerjaan \"{$task->title}\" diperbarui.");
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $title = $task->title;
        $task->delete();

        return back()->with('success', "Tugas \"{$title}\" berhasil dihapus.");
    }

    /**
     * Active operational users eligible for task assignment (excludes Super Admins).
     *
     * @return Collection<int, User>
     */
    private function assignableUsers(): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->whereIn('role', [
                UserRole::Staff->value,
                UserRole::ProjectAdmin->value,
            ])
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
    }
}
