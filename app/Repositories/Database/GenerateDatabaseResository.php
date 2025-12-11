<?php

namespace App\Repositories\Database;

use App\Repositories\GenerateRepositoryInterface;
use App\DTO\GenerateInDto;
use App\DTO\GenerateOutDto;

class GenerateDatabaseResository implements GenerateRepositoryInterface
{
    public function generate(GenerateInDto $dto): GenerateOutDto
    {
        return new GenerateOutDto(
            url: match ($dto->type) {
                'contract'     => $this->generateContract($dto->userId),
                'certificate'  => $this->generateCertificate($dto->userId),
                default        => throw new \Exception('Unknown type'),
        });
    }

    private function generateContract(int $userId): string
    {
        return "URL-to-generated-contract";
    }

    private function generateCertificate(int $userId): string
    {
        return "URL-to-certificate";
    }
}