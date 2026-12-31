<?php

namespace App\Http\Requests\Task;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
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
            'project_id' => ['required', 'integer', Rule::exists('projects', 'id')],
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function ($query): void {
                    $query->where('is_active', true)
                        ->whereIn('role', [
                            UserRole::Staff->value,
                            UserRole::ProjectAdmin->value,
                        ]);
                }),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'project_id.required' => 'Proyek wajib dipilih.',
            'project_id.exists' => 'Proyek yang dipilih tidak ditemukan.',
            'assigned_to.exists' => 'Penerima tugas harus merupakan pengguna operasional aktif (bukan Super Admin).',
            'title.required' => 'Judul tugas wajib diisi.',
            'priority.required' => 'Prioritas tugas wajib dipilih.',
            'status.required' => 'Status tugas wajib dipilih.',
            'due_date.date' => 'Format batas waktu tidak valid.',
        ];
    }
}
