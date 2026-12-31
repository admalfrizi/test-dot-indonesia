@extends('layouts.admin')

@section('title', 'Daftar Proyek')
@section('heading', 'Proyek')
@section('subheading', 'Daftar proyek internal beserta progres penyelesaian tugasnya.')

@can('create', \App\Models\Project::class)
    @section('actions')
        <a
            href="{{ route('projects.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500"
        >
            <span>Tambah Proyek</span>
        </a>
    @endsection
@endcan

@section('content')
<div class="rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="flex flex-col gap-4 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <nav aria-label="Filter status proyek" class="flex flex-wrap items-center gap-1.5">
            <a
                href="{{ route('projects.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                @if ($currentStatus === 'all') aria-current="page" @endif
                class="rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $currentStatus === 'all' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                Semua
            </a>
            @foreach ($statuses as $statusOption)
                @php $isActive = $currentStatus === $statusOption->value; @endphp
                <a
                    href="{{ route('projects.index', array_filter(['status' => $statusOption->value, 'q' => $search !== '' ? $search : null])) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $isActive ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    {{ $statusOption->label() }}
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('projects.index') }}" class="flex items-center gap-2">
            @if ($currentStatus !== 'all')
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <label for="project-search" class="sr-only">Cari proyek atau klien</label>
            <input
                type="search"
                id="project-search"
                name="q"
                value="{{ $search }}"
                enterkeyhint="search"
                placeholder="Cari proyek atau klien..."
                class="block w-full rounded-xl border border-slate-300 py-2 pr-3 pl-3.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 sm:w-64"
            >
            <button
                type="submit"
                class="cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
            >
                Cari
            </button>
            @if ($search !== '')
                <a
                    href="{{ route('projects.index', array_filter(['status' => $currentStatus !== 'all' ? $currentStatus : null])) }}"
                    class="rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800"
                >
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div tabindex="0" role="region" aria-labelledby="projects-table-caption" class="ResponsiveTable-wrapper">
        <table class="ResponsiveTable min-w-full divide-y divide-slate-200 text-left text-sm">
            <caption id="projects-table-caption" class="sr-only">Daftar proyek</caption>
            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3.5">Proyek</th>
                    <th scope="col" class="px-6 py-3.5">Status</th>
                    <th scope="col" class="px-6 py-3.5">Progres Tugas</th>
                    <th scope="col" class="px-6 py-3.5">Tenggat</th>
                    <th scope="col" class="px-6 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($projects as $project)
                    <tr class="transition hover:bg-slate-50/70">
                        <th scope="row" class="px-6 py-4 font-normal">
                            <a href="{{ route('projects.show', $project) }}" class="font-medium text-slate-900 hover:text-indigo-600">
                                {{ $project->name }}
                            </a>
                            @if ($project->client_name)
                                <p class="mt-0.5 text-xs text-slate-500">{{ $project->client_name }}</p>
                            @endif
                        </th>

                        <td data-label="Status" class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $project->status->badgeClasses() }}">
                                {{ $project->status->label() }}
                            </span>
                        </td>

                        <td data-label="Progres" class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $project->completed_tasks_count }} / {{ $project->tasks_count }} selesai
                        </td>

                        <td data-label="Tenggat" class="px-6 py-4 whitespace-nowrap text-slate-500">
                            {{ $project->deadline?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="inline-flex flex-wrap items-center justify-center gap-2">
                                <a
                                    href="{{ route('projects.show', $project) }}"
                                    class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-indigo-600"
                                >
                                    Detail
                                </a>

                                @can('update', $project)
                                    <a
                                        href="{{ route('projects.edit', $project) }}"
                                        class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-indigo-600"
                                    >
                                        Edit
                                    </a>
                                @endcan

                                @can('delete', $project)
                                    <button
                                        type="button"
                                        data-delete-action="{{ route('projects.destroy', $project) }}"
                                        data-delete-label="Proyek {{ $project->name }}"
                                        class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                            Belum ada proyek yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($projects->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $projects->links() }}
        </div>
    @endif
</div>
@endsection
