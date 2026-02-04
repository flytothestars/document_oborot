<?php

namespace App\Repositories\Interfaces;

use App\Models\DocumentSigners;
use Illuminate\Support\Collection;
use App\Models\Documents;

interface DocumentSignerInterface
{
    public function create(array $signers, bool $sequential, Documents $document): Collection;
    public function findByDocument(int $documentId): Collection;
    public function markAsSigned(
        int $signerIin,
        array $meta = []
    ): bool;
}
