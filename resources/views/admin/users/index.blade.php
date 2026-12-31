@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('heading', 'Manajemen User')
@section('subheading', 'Kelola seluruh akun pengguna sistem, hak akses role, serta status aktif.')

@section('actions')
    <a
        href="{{ route('admin.users.create') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        <span>Tambah User</span>
    </a>
@endsection

@section('content')
@php
    /** @var \App\Models\User $currentAdmin */
    $currentAdmin = auth()->user();
    $tabs = [
        'active' => ['label' => 'User Aktif', 'count' => $counts['active']],
        'inactive' => ['label' => 'Nonaktif', 'count' => $counts['inactive']],
        'all' => ['label' => 'Semua', 'count' => $counts['all']],
    ];
@endphp

<div class="rounded-2xl border border-slate-200 bg-white shadow-2xs">
    {{-- Filter Tabs & Search Bar --}}
    <div class="flex flex-col gap-4 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <nav aria-label="Filter status pengguna" class="flex flex-wrap items-center gap-1.5">
            @foreach ($tabs as $key => $tab)
                @php $isActiveTab = $currentStatus === $key; @endphp
                <a
                    href="{{ route('admin.users.index', array_filter(['status' => $key, 'q' => $search !== '' ? $search : null])) }}"
                    @if ($isActiveTab) aria-current="page" @endif
                    class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $isActiveTab ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    <span>{{ $tab['label'] }}</span>
                    <span class="rounded-full px-2 py-0.5 text-xs {{ $isActiveTab ? 'bg-indigo-600 text-white' : 'bg-slate-200/80 text-slate-700' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative flex-1 sm:w-64">
                <label for="user-search" class="sr-only">Cari nama atau email pengguna</label>
                <input
                    type="search"
                    id="user-search"
                    name="q"
                    value="{{ $search }}"
                    enterkeyhint="search"
                    placeholder="Cari nama atau email..."
                    class="block w-full rounded-xl border border-slate-300 py-2 pr-3 pl-3.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                >
            </div>
            <button
                type="submit"
                class="cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
            >
                Cari
            </button>
            @if ($search !== '')
                <a
                    href="{{ route('admin.users.index', ['status' => $currentStatus]) }}"
                    class="rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800"
                >
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Accessible Responsive Data Table --}}
    <div tabindex="0" role="region" aria-labelledby="users-table-caption" class="ResponsiveTable-wrapper">
        <table class="ResponsiveTable min-w-full divide-y divide-slate-200 text-left text-sm">
            <caption id="users-table-caption" class="sr-only">
                Daftar pengguna sistem berdasarkan filter {{ $currentStatus }}
            </caption>
            <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3.5">Pengguna</th>
                    <th scope="col" class="px-6 py-3.5">Role</th>
                    <th scope="col" class="px-6 py-3.5">Status</th>
                    <th scope="col" class="px-6 py-3.5">Terdaftar</th>
                    <th scope="col" class="px-6 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($users as $item)
                    @php $isSelf = $item->is($currentAdmin); @endphp
                    <tr class="transition hover:bg-slate-50/70">
                        <th scope="row" class="px-6 py-4 font-normal whitespace-nowrap">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-slate-900">{{ $item->name }}</span>
                                    @if ($isSelf)
                                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-600">
                                            Anda
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $item->email }}</p>
                            </div>
                        </th>

                        <td data-label="Role" class="px-6 py-4 whitespace-nowrap text-slate-700">
                            {{ $item->role->label() }}
                        </td>

                        <td data-label="Status" class="px-6 py-4 whitespace-nowrap">
                            @if ($item->is_active)
                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/20">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600 ring-1 ring-slate-500/20">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td data-label="Terdaftar" class="px-6 py-4 whitespace-nowrap text-slate-500">
                            {{ $item->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="inline-flex flex-wrap items-center justify-center gap-2">
                                <a
                                    href="{{ route('admin.users.edit', $item) }}"
                                    class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-indigo-600"
                                >
                                    Edit
                                </a>

                                @if (! $isSelf)
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border px-2.5 py-1.5 text-xs font-medium transition {{ $item->is_active ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                                        >
                                            {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        data-delete-action="{{ route('admin.users.destroy', $item) }}"
                                        data-delete-label="{{ $item->name }} ({{ $item->email }})"
                                        class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                            Tidak ada pengguna yang cocok dengan filter saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
