<?php

namespace App\Enums;

enum UserRole: string
{
    case Client = 'client';
    case MediaBuyer = 'media_buyer';
    case UgcCreator = 'ugc_creator';
    case Admin = 'admin';

// without admin
    public static function registrable(): array
    {
        return [self::Client, self::MediaBuyer, self::UgcCreator];
    }


    public static function providers(): array
    {
        return [self::MediaBuyer, self::UgcCreator];
    }
 // to validation
    public static function registrableValues(): array
    {
        return array_map(fn (self $role) => $role->value, self::registrable());
    }

    public function isProvider(): bool
    {
        return in_array($this, self::providers(), true);
    }
}
