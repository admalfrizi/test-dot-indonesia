<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display operational summary tailored to the authenticated user's role.
     */
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $isManager = $user->canManageProjects();

        $taskScopeQuery = Task::query();
        if (! $isManager) {
            $taskScopeQuery->where('assigned_to', $user->id);
        }

        $stats = [
            'active_projects' => Project::query()->where('status', ProjectStatus::InProgress)->count(),
            'total_projects' => Project::query()->count(),
            'pending_tasks' => (clone $taskScopeQuery)->where('status', '!=', TaskStatus::Done)->count(),
            'completed_tasks' => (clone $taskScopeQuery)->where('status', TaskStatus::Done)->count(),
        ];

        $focusTasks = (clone $taskScopeQuery)
            ->with(['project', 'assignee'])
            ->where('status', '!=', TaskStatus::Done)
            ->orderByRaw('due_date IS NULL ASC')
            ->orderBy('due_date')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'focusTasks' => $focusTasks,
            'isManager' => $isManager,
        ]);
    }
}
