<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'Belum Dikerjakan',
            self::InProgress => 'Sedang Dikerjakan',
            self::Done => 'Selesai',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Todo => 'bg-slate-100 text-slate-700 ring-1 ring-slate-500/20',
            self::InProgress => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
            self::Done => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
        };
    }
}
