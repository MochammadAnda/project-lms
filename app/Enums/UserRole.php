<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Tutor = 'tutor';
    case Student = 'student';
    case Parent = 'parent';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Tutor => 'Tutor',
            self::Student => 'Siswa',
            self::Parent => 'Orang Tua / Wali',
        };
    }
}
