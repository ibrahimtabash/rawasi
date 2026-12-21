<?php

namespace App\Enums;

enum MessageStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Replied = 'replied';
    case Archived = 'archived';

    public function label(): string
    {
        return __('admin.message_status.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'blue',
            self::InProgress => 'amber',
            self::Replied => 'green',
            self::Archived => 'zinc',
        };
    }
}
