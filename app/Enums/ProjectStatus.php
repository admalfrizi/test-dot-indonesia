<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'planning';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Planning => 'Perencanaan',
            self::InProgress => 'Berjalan',
            self::Completed => 'Selesai',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Planning => 'bg-slate-100 text-slate-700 ring-1 ring-slate-500/20',
            self::InProgress => 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20',
            self::Completed => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
        };
    }
}
