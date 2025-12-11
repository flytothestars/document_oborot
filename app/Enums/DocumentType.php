<?php

namespace App\Enums;

enum DocumentType: string
{
    case CONTRACT = 'contract';
    case REFERENCE = 'reference';

    public static function fromRequest(string $type): self
    {
        return self::from($type);
    }
}
