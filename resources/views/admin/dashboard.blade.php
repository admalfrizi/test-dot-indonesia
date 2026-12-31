@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <p class="text-xs font-medium text-slate-500">Proyek Berjalan</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['active_projects'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <p class="text-xs font-medium text-slate-500">Total Proyek</p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['total_projects'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <p class="text-xs font-medium text-slate-500">
            {{ $isManager ? 'Tugas Belum Selesai' : 'Tugas Saya (Aktif)' }}
        </p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['pending_tasks'] }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <p class="text-xs font-medium text-slate-500">
            {{ $isManager ? 'Tugas Selesai' : 'Tugas Saya (Selesai)' }}
        </p>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['completed_tasks'] }}</p>
    </div>
</div>

<div class="rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <h2 class="text-sm font-semibold text-slate-900">
            {{ $isManager ? 'Tugas Aktif Terdekat' : 'Tugas Aktif Anda' }}
        </h2>
        <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">
            Lihat Semua Tugas
        </a>
    </div>

    <div tabindex="0" role="region" aria-labelledby="dashboard-tasks-caption" class="ResponsiveTable-wrapper">
        <table class="ResponsiveTable min-w-full divide-y divide-slate-200 text-left text-sm">
            <caption id="dashboard-tasks-caption" class="sr-only">Daftar tugas aktif terdekat</caption>
            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3">Tugas</th>
                    <th scope="col" class="px-6 py-3">Proyek</th>
                    @if ($isManager)
                        <th scope="col" class="px-6 py-3">Penerima</th>
                    @endif
                    <th scope="col" class="px-6 py-3">Prioritas</th>
                    <th scope="col" class="px-6 py-3">Batas Waktu</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($focusTasks as $task)
                    <tr class="hover:bg-slate-50/70">
                        <th scope="row" class="px-6 py-3.5 font-medium text-slate-900">
                            {{ $task->title }}
                        </th>
                        <td data-label="Proyek" class="px-6 py-3.5 whitespace-nowrap">
                            @if ($task->project)
                                <a href="{{ route('projects.show', $task->project) }}" class="text-slate-700 hover:text-indigo-600">
                                    {{ $task->project->name }}
                                </a>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        @if ($isManager)
                            <td data-label="Penerima" class="px-6 py-3.5 whitespace-nowrap text-slate-600">
                                {{ $task->assignee?->name ?? 'Belum ditugaskan' }}
                            </td>
                        @endif
                        <td data-label="Prioritas" class="px-6 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $task->priority->badgeClasses() }}">
                                {{ $task->priority->label() }}
                            </span>
                        </td>
                        <td data-label="Batas Waktu" class="px-6 py-3.5 whitespace-nowrap text-slate-600">
                            {{ $task->due_date?->format('d M Y') ?? '-' }}
                        </td>
                        <td data-label="Status" class="px-6 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $task->status->badgeClasses() }}">
                                {{ $task->status->label() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isManager ? 6 : 5 }}" class="px-6 py-8 text-center text-sm text-slate-500">
                            Tidak ada tugas aktif yang perlu ditindaklanjuti saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
