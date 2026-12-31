@extends('layouts.guest')

@section('title', 'Masuk ke Admin Panel')

@section('content')
<div class="mx-auto w-full max-w-md">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
            Masuk
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            Gunakan akun terdaftar untuk mengakses panel.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if ($errors->any())
            <div role="alert" id="login-error-summary" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-medium">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">
                    Alamat Email
                </label>
                <div class="mt-1.5">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        autofocus
                        @if ($errors->has('email')) aria-invalid="true" aria-describedby="login-error-summary" @endif
                        placeholder="admin@dot.co.id"
                        class="block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-xs transition focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">
                    Kata Sandi
                </label>
                <div class="relative mt-1.5">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        @if ($errors->has('password')) aria-invalid="true" aria-describedby="login-error-summary" @endif
                        placeholder="••••••••"
                        class="block w-full rounded-xl border border-slate-300 py-2.5 pr-11 pl-3.5 text-sm text-slate-900 placeholder-slate-400 shadow-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
                    >
                    <button
                        type="button"
                        data-toggle-password="password"
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition hover:text-slate-600 focus:outline-none"
                    >
                        <svg data-icon-show class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-icon-hide class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600 select-none">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600"
                    >
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
