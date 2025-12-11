<?php

namespace App\Repositories;

use App\DTO\GenerateOutDto;
use App\DTO\GenerateInDto;

interface GenerateRepositoryInterface
{
    public function generate(GenerateInDto $dto): GenerateOutDto;
}
