<?php

namespace App\Actions\Main;

use App\Repositories\GenerateRepositoryInterface;
use App\DTO\GenerateInDto;
use App\DTO\GenerateOutDto;

class GenerateAction
{
    public function __construct(
        private GenerateRepositoryInterface $repository
    ) {}

    public function __invoke(GenerateInDto $dto): GenerateOutDto 
    {
        return $this->repository->generate($dto);
    }
}
