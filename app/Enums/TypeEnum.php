<?php

namespace App\Enums;

enum TypeEnum: int
{
    case SERVICE = 1;
    case ABOUT = 2;
    case QUESTION = 3;
    case TESTIMONIALS = 4;
    case TEAM = 5;
    case CLIENT = 6;

    public function label(): string
    {
        return match ($this) {
            self::SERVICE => 'services',
            self::ABOUT => 'about',
            self::QUESTION => 'questions',
            self::TESTIMONIALS => 'testimonials',
            self::TEAM => 'team',
            self::CLIENT => 'clients',
        };
    }
}
