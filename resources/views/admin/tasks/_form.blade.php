@php
    /** @var \App\Models\Task|null $task */
    $task ??= null;
    $isEdit = $task !== null;
    $defaultProjectId = old('project_id', $task?->project_id ?? ($selectedProjectId ?? null));
@endphp

@if (! $isEdit && ! empty($selectedProjectId))
    <input type="hidden" name="redirect_to_project" value="1">
@endif

<div class="space-y-5">
    <div>
        <label for="project_id" class="block text-sm font-medium text-slate-700">
            Proyek <span class="text-red-500">*</span>
        </label>
        <select
            id="project_id"
            name="project_id"
            required
            class="mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('project_id') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
            <option value="">-- Pilih Proyek --</option>
            @foreach ($projects as $projectOption)
                <option value="{{ $projectOption->id }}" @selected((int) $defaultProjectId === $projectOption->id)>
                    {{ $projectOption->name }}
                </option>
            @endforeach
        </select>
        @error('project_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="title" class="block text-sm font-medium text-slate-700">
            Judul Tugas <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $task?->title) }}"
            required
            placeholder="Contoh: Implementasi validasi endpoint pembayaran"
            class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
        >
        @error('title')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="assigned_to" class="block text-sm font-medium text-slate-700">
                Ditugaskan Kepada
            </label>
            <select
                id="assigned_to"
                name="assigned_to"
                class="mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('assigned_to') ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' }}"
            >
                <option value="">-- Belum ditugaskan --</option>
                @foreach ($assignees as $assignee)
                    <option
                        value="{{ $assignee->id }}"
                        @selected((int) old('assigned_to', $task?->assigned_to) === $assignee->id)
                    >
                        {{ $assignee->name }} ({{ $assignee->role->label() }})
                    </option>
                @endforeach
            </select>
            @error('assigned_to')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-slate-700">
                Batas Waktu
            </label>
            <input
                type="date"
                id="due_date"
                name="due_date"
                value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
                class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
            @error('due_date')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="priority" class="block text-sm font-medium text-slate-700">
                Prioritas <span class="text-red-500">*</span>
            </label>
            <select
                id="priority"
                name="priority"
                required
                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
                @foreach ($priorities as $priorityOption)
                    <option
                        value="{{ $priorityOption->value }}"
                        @selected(old('priority', $task?->priority->value ?? \App\Enums\TaskPriority::Medium->value) === $priorityOption->value)
                    >
                        {{ $priorityOption->label() }}
                    </option>
                @endforeach
            </select>
            @error('priority')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-slate-700">
                Status Pengerjaan <span class="text-red-500">*</span>
            </label>
            <select
                id="status"
                name="status"
                required
                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
            >
                @foreach ($statuses as $statusOption)
                    <option
                        value="{{ $statusOption->value }}"
                        @selected(old('status', $task?->status->value ?? \App\Enums\TaskStatus::Todo->value) === $statusOption->value)
                    >
                        {{ $statusOption->label() }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">
            Deskripsi Tugas
        </label>
        <textarea
            id="description"
            name="description"
            rows="3"
            placeholder="Catatan teknis atau kriteria penyelesaian..."
            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20"
        >{{ old('description', $task?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
