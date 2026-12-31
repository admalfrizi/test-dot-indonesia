@extends('layouts.admin')

@section('title', 'Daftar Tugas')
@section('heading', 'Tugas')
@section('subheading', 'Pantau dan perbarui status pengerjaan tugas proyek.')

@can('create', \App\Models\Task::class)
    @section('actions')
        <a
            href="{{ route('tasks.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500"
        >
            <span>Tambah Tugas</span>
        </a>
    @endsection
@endcan

@section('content')
@php
    $canManage = auth()->user()->canManageProjects();
@endphp

<div class="rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="space-y-4 border-b border-slate-200 p-4 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Cakupan tugas" class="flex items-center gap-1.5">
                <a
                    href="{{ route('tasks.index', array_filter(['scope' => 'mine', 'status' => $currentStatus !== 'all' ? $currentStatus : null, 'priority' => $currentPriority !== 'all' ? $currentPriority : null, 'project_id' => $currentProjectId ?: null, 'q' => $search !== '' ? $search : null])) }}"
                    @if ($currentScope === 'mine') aria-current="page" @endif
                    class="rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $currentScope === 'mine' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    Tugas Saya
                </a>
                <a
                    href="{{ route('tasks.index', array_filter(['scope' => 'all', 'status' => $currentStatus !== 'all' ? $currentStatus : null, 'priority' => $currentPriority !== 'all' ? $currentPriority : null, 'project_id' => $currentProjectId ?: null, 'q' => $search !== '' ? $search : null])) }}"
                    @if ($currentScope === 'all') aria-current="page" @endif
                    class="rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $currentScope === 'all' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    Semua Tugas
                </a>
            </nav>
        </div>

        <form method="GET" action="{{ route('tasks.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
            <input type="hidden" name="scope" value="{{ $currentScope }}">

            <div>
                <label for="filter-project" class="sr-only">Filter Proyek</label>
                <select
                    id="filter-project"
                    name="project_id"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                >
                    <option value="">Semua Proyek</option>
                    @foreach ($projects as $projectOption)
                        <option value="{{ $projectOption->id }}" @selected($currentProjectId === $projectOption->id)>
                            {{ $projectOption->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-status" class="sr-only">Filter Status</label>
                <select
                    id="filter-status"
                    name="status"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                >
                    <option value="all">Semua Status</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($currentStatus === $statusOption->value)>
                            {{ $statusOption->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-priority" class="sr-only">Filter Prioritas</label>
                <select
                    id="filter-priority"
                    name="priority"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                >
                    <option value="all">Semua Prioritas</option>
                    @foreach ($priorities as $priorityOption)
                        <option value="{{ $priorityOption->value }}" @selected($currentPriority === $priorityOption->value)>
                            {{ $priorityOption->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="task-search" class="sr-only">Cari judul tugas</label>
                <input
                    type="search"
                    id="task-search"
                    name="q"
                    value="{{ $search }}"
                    enterkeyhint="search"
                    placeholder="Cari judul tugas..."
                    class="block w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                >
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                >
                    Terapkan
                </button>
                @if ($currentStatus !== 'all' || $currentPriority !== 'all' || $currentProjectId || $search !== '')
                    <a
                        href="{{ route('tasks.index', ['scope' => $currentScope]) }}"
                        class="rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div tabindex="0" role="region" aria-labelledby="tasks-table-caption" class="ResponsiveTable-wrapper">
        <table class="ResponsiveTable min-w-full divide-y divide-slate-200 text-left text-sm">
            <caption id="tasks-table-caption" class="sr-only">Daftar tugas proyek</caption>
            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3.5">Tugas</th>
                    <th scope="col" class="px-6 py-3.5">Proyek</th>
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
                            @if ($task->completed_at)
                                <p class="mt-0.5 text-xs text-emerald-600">
                                    Selesai {{ $task->completed_at->format('d M Y H:i') }}
                                </p>
                            @elseif ($task->description)
                                <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $task->description }}</p>
                            @endif
                        </th>

                        <td data-label="Proyek" class="px-6 py-4 whitespace-nowrap">
                            @if ($task->project)
                                <a href="{{ route('projects.show', $task->project) }}" class="text-slate-700 hover:text-indigo-600">
                                    {{ $task->project->name }}
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>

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
                                <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline-flex items-center">
                                    @csrf
                                    @method('PATCH')
                                    <label for="status-select-{{ $task->id }}" class="sr-only">Ubah status {{ $task->title }}</label>
                                    <select
                                        id="status-select-{{ $task->id }}"
                                        name="status"
                                        data-auto-submit
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                                    >
                                        @foreach ($statuses as $statusOption)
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
                        <td colspan="{{ $canManage ? 7 : 6 }}" class="px-6 py-10 text-center text-sm text-slate-500">
                            Tidak ada tugas yang cocok dengan filter saat ini.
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
