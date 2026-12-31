@extends('layouts.admin')

@section('title', 'Edit Proyek')
@section('heading', 'Edit Proyek')

@section('content')
<div class="max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-slate-900">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Detail Proyek</span>
        </a>
    </div>

    <form method="POST" action="{{ route('projects.update', $project) }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @method('PUT')

        @include('admin.projects._form')

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <a
                href="{{ route('projects.show', $project) }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Batal
            </a>
            <button
                type="submit"
                class="cursor-pointer rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
