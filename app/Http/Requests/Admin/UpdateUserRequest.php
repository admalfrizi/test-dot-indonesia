<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * Normalize boolean toggle state prior to validation.
     */
    protected function prepareForValidation(): void
    {
        /** @var User $targetUser */
        $targetUser = $this->route('user');

        $this->merge([
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : $targetUser->is_active,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var User $targetUser */
        $targetUser = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($targetUser->id),
            ],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * Prevent Super Admins from locking themselves out by deactivating or demoting their own account.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var User $targetUser */
                $targetUser = $this->route('user');

                if (! $targetUser->is($this->user())) {
                    return;
                }

                if (! $this->boolean('is_active')) {
                    $validator->errors()->add(
                        'is_active',
                        'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.',
                    );
                }

                if ($this->input('role') !== UserRole::SuperAdmin->value) {
                    $validator->errors()->add(
                        'role',
                        'Anda tidak dapat menurunkan role akun Super Admin Anda sendiri.',
                    );
                }
            },
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.Illuminate\Validation\Rules\Enum' => 'Role pengguna yang dipilih tidak valid.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi baru minimal terdiri dari :min karakter.',
        ];
    }
}
