<?php

namespace App\Enums;

enum ContactSubject: string
{
    case Product = 'product';
    case Partnership = 'partnership';
    case Support = 'support';
    case General = 'general';

    public function label(): string
    {
        return __('contact.form.subject.options.'.$this->value);
    }
}
