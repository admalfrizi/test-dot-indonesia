<?php

namespace App\Http\Requests\Project;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageProjects();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'deadline' => ['nullable', 'date'],
        ];
    }

    /**
     * Enforce business rule: a project cannot be marked Completed while incomplete tasks remain.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('status') !== ProjectStatus::Completed->value) {
                    return;
                }

                /** @var Project $project */
                $project = $this->route('project');

                if ($project->hasIncompleteTasks()) {
                    $validator->errors()->add(
                        'status',
                        'Proyek belum dapat ditandai Selesai karena masih terdapat tugas yang belum selesai.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama proyek wajib diisi.',
            'status.required' => 'Status proyek wajib dipilih.',
            'deadline.date' => 'Format tanggal tenggat proyek tidak valid.',
        ];
    }
}
