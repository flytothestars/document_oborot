<?php

namespace App\Repositories\Database;

use App\Repositories\GenerateRepositoryInterface;
use App\DTO\GenerateInDto;
use App\DTO\GenerateOutDto;
use App\Models\Document;

class GenerateDatabaseRepository implements GenerateRepositoryInterface
{
    public function generate(GenerateInDto $dto): GenerateOutDto
    {
        return new GenerateOutDto(
            url: match ($dto->type) {
                'contract'     => $this->generateContract($dto->userId),
                'certificate'  => $this->generateCertificate($dto->userId),
                default        => throw new \Exception('Unknown type'),
            }
        );
    }

    private function generateContract(int $userId): string
    {
        $document = Document::create([
            'type' => 'contract',
            'user_id' => $userId,
            'url' => '',
        ]);

        $documentUrl = config('app.url') . "/document/mok/contract/{$document->uuid}";
        $document->update(['url' => $documentUrl]);

        return $documentUrl;
    }

    private function generateCertificate(int $userId): string
    {
        return "URL-to-certificate";
    }
}
