@php
    /** @var \App\Models\Project|null $project */
    $project ??= null;
    $isEdit = $project !== null;
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">
            Nama Proyek <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $project?->name) }}"
            required
            placeholder="Contoh: Revamp Portal Backoffice"
            class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="client_name" class="block text-sm font-medium text-slate-700">
                Klien / Divisi
            </label>
            <input
                type="text"
                id="client_name"
                name="client_name"
                value="{{ old('client_name', $project?->client_name) }}"
                placeholder="Contoh: PT Nusantara Logistik"
                class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
            @error('client_name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="deadline" class="block text-sm font-medium text-slate-700">
                Tenggat Proyek
            </label>
            <input
                type="date"
                id="deadline"
                name="deadline"
                value="{{ old('deadline', $project?->deadline?->format('Y-m-d')) }}"
                class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
            @error('deadline')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700">
            Status Proyek <span class="text-red-500">*</span>
        </label>
        <select
            id="status"
            name="status"
            required
            class="mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
            @foreach ($statuses as $statusOption)
                <option
                    value="{{ $statusOption->value }}"
                    @selected(old('status', $project?->status->value ?? \App\Enums\ProjectStatus::Planning->value) === $statusOption->value)
                >
                    {{ $statusOption->label() }}
                </option>
            @endforeach
        </select>
        @if ($isEdit)
            <p class="mt-1 text-xs text-slate-500">
                Catatan: Status Selesai hanya dapat dipilih jika seluruh tugas pada proyek ini sudah selesai.
            </p>
        @endif
        @error('status')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">
            Deskripsi
        </label>
        <textarea
            id="description"
            name="description"
            rows="3"
            placeholder="Ringkasan ruang lingkup proyek..."
            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
        >{{ old('description', $project?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
