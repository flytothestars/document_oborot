<?php 

namespace App\DTO;

class GenerateOutDto
{
    public function __construct(
        public readonly string $url,
    ) {}
}
