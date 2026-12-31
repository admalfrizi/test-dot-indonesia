@php
    /** @var \App\Models\User|null $managedUser */
    $managedUser ??= null;
    $isEdit = $managedUser !== null;
    $isEditingSelf = $isEdit && $managedUser->is(auth()->user());
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">
            Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $managedUser?->name) }}"
            autocomplete="off"
            required
            placeholder="Contoh: Budi Santoso"
            class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">
            Alamat Email <span class="text-red-500">*</span>
        </label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $managedUser?->email) }}"
            autocomplete="off"
            spellcheck="false"
            required
            placeholder="nama@dot.co.id"
            class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-slate-700">
            Role Pengguna <span class="text-red-500">*</span>
        </label>
        @if ($isEditingSelf)
            <input type="hidden" name="role" value="{{ $managedUser->role->value }}">
            <input
                type="text"
                id="role"
                value="{{ $managedUser->role->label() }} (Akun Anda saat ini)"
                disabled
                class="mt-1.5 block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500"
            >
        @else
            <select
                id="role"
                name="role"
                required
                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
                @foreach ($roles as $roleOption)
                    <option
                        value="{{ $roleOption->value }}"
                        @selected(old('role', $managedUser?->role->value ?? \App\Enums\UserRole::Staff->value) === $roleOption->value)
                    >
                        {{ $roleOption->label() }}
                    </option>
                @endforeach
            </select>
        @endif
        @error('role')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">
                {{ $isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}
                @if (! $isEdit)
                    <span class="text-red-500">*</span>
                @endif
            </label>
            <div class="relative mt-1.5">
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    @if (! $isEdit) required @endif
                    placeholder="{{ $isEdit ? 'Kosongkan jika tetap' : 'Minimal 8 karakter' }}"
                    class="block w-full rounded-xl border py-2.5 pr-11 pl-3.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
                >
                <button
                    type="button"
                    data-toggle-password="password"
                    aria-pressed="false"
                    aria-label="Tampilkan kata sandi"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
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
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                Konfirmasi Kata Sandi
                @if (! $isEdit)
                    <span class="text-red-500">*</span>
                @endif
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                @if (! $isEdit) required @endif
                placeholder="Ulangi kata sandi"
                class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
        @if ($isEditingSelf)
            <input type="hidden" name="is_active" value="1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-800">Status Akun Aktif</p>
                    <p class="text-xs text-slate-500">Akun yang sedang Anda gunakan selalu tetap aktif.</p>
                </div>
                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Aktif</span>
            </div>
        @else
            <input type="hidden" name="is_active" value="0">
            <label for="is_active" class="flex cursor-pointer items-start gap-3">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    @checked((bool) old('is_active', $managedUser?->is_active ?? true))
                    class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600"
                >
                <span>
                    <span class="block text-sm font-medium text-slate-800">Aktifkan Akun Pengguna</span>
                    <span class="block text-xs text-slate-500">Hanya pengguna dengan status aktif yang diizinkan masuk ke dalam sistem.</span>
                </span>
            </label>
        @endif
        @error('is_active')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
