<?php

namespace App\Repositories\Interfaces;

use App\Models\Document;
use App\DTO\UploadDocumentInputDTO;

interface DocumentRepositoryInterface
{
    public function create(UploadDocumentInputDTO $dto): Document;

    public function findById(int $id): ?Document;

    public function findByIin(string $iin): ?Document;

    public function delete(int $id): bool;
}