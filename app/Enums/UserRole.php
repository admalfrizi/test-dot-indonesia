<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case ProjectAdmin = 'project_admin';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::ProjectAdmin => 'Admin Project',
            self::Staff => 'Staff',
        };
    }
}
