<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Admin Panel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">
@php
    /** @var \App\Models\User $currentUser */
    $currentUser = auth()->user();
@endphp

{{-- Mobile Navigation Drawer (<dialog> top-layer) --}}
<dialog id="drawer" class="Drawer lg:hidden" aria-label="Menu navigasi utama">
    <div class="Drawer-scroller">
        <nav class="Drawer-sheet bg-slate-900 text-white shadow-xl">
            <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">
                <span class="text-base font-semibold tracking-tight text-white">Admin Panel</span>
                <button
                    type="button"
                    id="drawer-close"
                    aria-label="Tutup menu navigasi"
                    autofocus
                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-800 hover:text-white"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @include('admin.partials.sidebar-nav')
        </nav>
    </div>
</dialog>

{{-- Global Native <dialog> Confirmation Modal for Delete Actions --}}
<dialog id="confirm-delete-dialog" closedby="any" aria-labelledby="confirm-delete-title" class="ConfirmDialog">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex items-start gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h1 id="confirm-delete-title" class="text-base font-semibold text-slate-900">
                    Konfirmasi Penghapusan
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus <span id="confirm-delete-target" class="font-semibold text-slate-900">item ini</span>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form id="confirm-delete-form" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button
                type="button"
                data-dialog-cancel
                autofocus
                class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Batal
            </button>
            <button
                type="submit"
                class="cursor-pointer rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-2xs transition hover:bg-red-500"
            >
                Ya, Hapus
            </button>
        </form>
    </div>
</dialog>

<div class="flex min-h-svh">
    {{-- Desktop Persistent Sidebar --}}
    <aside class="hidden lg:fixed lg:inset-y-0 lg:z-30 lg:flex lg:w-64 lg:flex-col bg-slate-900 text-white">
        <div class="flex h-16 shrink-0 items-center border-b border-slate-800 px-6">
            <span class="text-base font-semibold tracking-tight text-white">Admin Panel</span>
        </div>

        @include('admin.partials.sidebar-nav')
    </aside>

    {{-- Main Content Area --}}
    <div class="flex flex-1 flex-col lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    id="drawer-open"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="drawer"
                    class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div>
                    <h1 class="text-lg font-semibold text-slate-900">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>
            </div>

            <div class="flex items-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-2xs transition hover:bg-slate-50 hover:text-red-600"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl space-y-6">
                @if (session('success'))
                    <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @hasSection('actions')
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        @hasSection('subheading')
                            <p class="text-sm text-slate-600">@yield('subheading')</p>
                        @else
                            <div></div>
                        @endif
                        <div class="flex items-center gap-2">
                            @yield('actions')
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>
</body>
</html>
