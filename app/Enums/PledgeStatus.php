<?php

namespace App\Enums;

enum PledgeStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Received = 'received';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('admin.pledge_status.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'blue',
            self::Contacted => 'amber',
            self::Received => 'green',
            self::Cancelled => 'red',
        };
    }
}
