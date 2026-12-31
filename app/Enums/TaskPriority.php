<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Rendah',
            self::Medium => 'Sedang',
            self::High => 'Tinggi',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-slate-100 text-slate-600 ring-1 ring-slate-500/20',
            self::Medium => 'bg-sky-50 text-sky-700 ring-1 ring-sky-600/20',
            self::High => 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20',
        };
    }
}
