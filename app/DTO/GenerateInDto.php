<?php

namespace App\DTO;

class GenerateInDto
{
    public function __construct(
        public readonly string $type,
        public readonly int $userId,
    ) {}
}
