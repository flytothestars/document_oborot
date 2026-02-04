<?php

namespace App\Repositories\Interfaces;

use App\Models\DocumentSigners;
use Illuminate\Support\Collection;

interface DocumentSignerInterface
{
    public function create(array $signers, int $documentId): Collection;
    public function findByDocument(int $documentId): ?DocumentSigners;
    public function markAsSigned(
        int $signerIin,
        array $meta = []
    ): bool;
}
