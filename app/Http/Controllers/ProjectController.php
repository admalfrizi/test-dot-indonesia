<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Project::class);

        $status = $request->string('status', 'all')->toString();
        $validStatuses = array_column(ProjectStatus::cases(), 'value');
        if (! in_array($status, $validStatuses, true)) {
            $status = 'all';
        }

        $search = trim($request->string('q')->toString());

        $query = Project::query()
            ->with('creator')
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($q) => $q->where('status', TaskStatus::Done->value),
            ]);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search), '%_\\');
            $like = "%{$escaped}%";

            $query->where(function ($subQuery) use ($like): void {
                $subQuery
                    ->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(client_name, \'\')) LIKE ?', [$like]);
            });
        }

        $projects = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'statuses' => ProjectStatus::cases(),
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('admin.projects.create', [
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', "Proyek {$project->name} berhasil dibuat.");
    }

    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load('creator')->loadCount([
            'tasks',
            'tasks as completed_tasks_count' => fn ($q) => $q->where('status', TaskStatus::Done->value),
        ]);

        $tasks = $project->tasks()
            ->with('assignee')
            ->orderByRaw('due_date IS NULL ASC')
            ->orderBy('due_date')
            ->latest('id')
            ->paginate(15);

        return view('admin.projects.show', [
            'project' => $project,
            'tasks' => $tasks,
            'taskStatuses' => TaskStatus::cases(),
        ]);
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('admin.projects.edit', [
            'project' => $project,
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', "Data proyek {$project->name} berhasil diperbarui.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $name = $project->name;
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', "Proyek {$name} beserta seluruh tugasnya berhasil dihapus.");
    }
}
