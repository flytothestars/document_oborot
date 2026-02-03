<?php

namespace App\Repositories\Interfaces;

use App\Models\DocumentSigners;

interface DocumentSignerInterface
{
    public function create(int $documentId, array $signers): DocumentSigners;
    public function findByDocument(int $documentId): ?DocumentSigners;
    public function markAsSigned(
        int $signerId,
        array $meta = []
    ): bool;
}
