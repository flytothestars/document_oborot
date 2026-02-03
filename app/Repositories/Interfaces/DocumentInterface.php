<?php

namespace App\Repositories\Interfaces;

use App\Models\Documents;
use App\DTO\UploadDocumentInputDTO;

interface DocumentInterface
{
    public function create(UploadDocumentInputDTO $dto): Documents;

    public function findById(int $id): ?Documents;

    public function findByIin(string $iin): ?Documents;

    public function delete(int $id): bool;
}