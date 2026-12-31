@extends('layouts.admin')

@section('title', $project->name)
@section('heading', 'Detail Proyek')

@section('content')
@php
    $canManage = auth()->user()->canManageProjects();
@endphp

<div>
    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-slate-900">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        <span>Kembali ke Daftar Proyek</span>
    </a>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl font-semibold text-slate-900">{{ $project->name }}</h2>
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $project->status->badgeClasses() }}">
                    {{ $project->status->label() }}
                </span>
            </div>
            @if ($project->client_name)
                <p class="text-sm text-slate-600">Klien / Divisi: <span class="font-medium text-slate-800">{{ $project->client_name }}</span></p>
            @endif
            @if ($project->description)
                <p class="pt-1 text-sm text-slate-600">{{ $project->description }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @can('update', $project)
                <a
                    href="{{ route('projects.edit', $project) }}"
                    class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Edit Proyek
                </a>
            @endcan

            @can('create', \App\Models\Task::class)
                <a
                    href="{{ route('tasks.create', ['project_id' => $project->id]) }}"
                    class="rounded-xl bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500"
                >
                    Tambah Tugas
                </a>
            @endcan
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 text-sm sm:grid-cols-3">
        <div>
            <span class="text-slate-500">Progres Penyelesaian:</span>
            <span class="ml-1 font-medium text-slate-900">{{ $project->completed_tasks_count }} / {{ $project->tasks_count }} tugas selesai</span>
        </div>
        <div>
            <span class="text-slate-500">Tenggat:</span>
            <span class="ml-1 font-medium text-slate-900">{{ $project->deadline?->format('d M Y') ?? '-' }}</span>
        </div>
        <div>
            <span class="text-slate-500">Dibuat Oleh:</span>
            <span class="ml-1 font-medium text-slate-900">{{ $project->creator?->name ?? '-' }}</span>
        </div>
    </div>
</div>

<div class="rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="border-b border-slate-200 px-6 py-4">
        <h3 class="text-sm font-semibold text-slate-900">Daftar Tugas Proyek</h3>
    </div>

    <div tabindex="0" role="region" aria-labelledby="project-tasks-caption" class="ResponsiveTable-wrapper">
        <table class="ResponsiveTable min-w-full divide-y divide-slate-200 text-left text-sm">
            <caption id="project-tasks-caption" class="sr-only">Daftar tugas pada proyek {{ $project->name }}</caption>
            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3.5">Judul Tugas</th>
                    <th scope="col" class="px-6 py-3.5">Penerima</th>
                    <th scope="col" class="px-6 py-3.5">Prioritas</th>
                    <th scope="col" class="px-6 py-3.5">Batas Waktu</th>
                    <th scope="col" class="px-6 py-3.5">Status</th>
                    @if ($canManage)
                        <th scope="col" class="px-6 py-3.5 text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($tasks as $task)
                    <tr class="hover:bg-slate-50/70">
                        <th scope="row" class="px-6 py-4 font-normal">
                            <p class="font-medium text-slate-900">{{ $task->title }}</p>
                            @if ($task->description)
                                <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $task->description }}</p>
                            @endif
                        </th>

                        <td data-label="Penerima" class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $task->assignee?->name ?? 'Belum ditugaskan' }}
                        </td>

                        <td data-label="Prioritas" class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $task->priority->badgeClasses() }}">
                                {{ $task->priority->label() }}
                            </span>
                        </td>

                        <td data-label="Batas Waktu" class="px-6 py-4 whitespace-nowrap text-slate-500">
                            {{ $task->due_date?->format('d M Y') ?? '-' }}
                        </td>

                        <td data-label="Status" class="px-6 py-4 whitespace-nowrap">
                            @can('updateStatus', $task)
                                <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <label for="task-status-{{ $task->id }}" class="sr-only">Ubah status {{ $task->title }}</label>
                                    <select
                                        id="task-status-{{ $task->id }}"
                                        name="status"
                                        data-auto-submit
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                    >
                                        @foreach ($taskStatuses as $statusOption)
                                            <option value="{{ $statusOption->value }}" @selected($task->status === $statusOption)>
                                                {{ $statusOption->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $task->status->badgeClasses() }}">
                                    {{ $task->status->label() }}
                                </span>
                            @endcan
                        </td>

                        @if ($canManage)
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="inline-flex flex-wrap items-center justify-center gap-2">
                                    <a
                                        href="{{ route('tasks.edit', $task) }}"
                                        class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-indigo-600"
                                    >
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        data-delete-action="{{ route('tasks.destroy', $task) }}"
                                        data-delete-label="Tugas {{ $task->title }}"
                                        class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $canManage ? 6 : 5 }}" class="px-6 py-8 text-center text-sm text-slate-500">
                            Belum ada tugas pada proyek ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($tasks->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
