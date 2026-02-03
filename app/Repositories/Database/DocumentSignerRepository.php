<?php

namespace App\Repositories\Database;

use App\Models\DocumentSigners;
use App\Repositories\Interfaces\DocumentSignerInterface;

class DocumentSignerRepository implements DocumentSignerInterface
{
    public function __construct(
        private DocumentSigners $model
    ) {}

    public function create(int $documentId, array $signers): DocumentSigners
    {
        return $this->model->create([
            'document_id' => $documentId,
            'user_id'     => $signers['user_id'] ?? null,
            'status'      => $signers['status'] ?? 'pending',
            'sign_method' => $signers['sign_method'] ?? 'api',
            'meta'        => $signers['meta'] ?? [],
        ]);
    }

    public function findByDocument(int $documentId): ?DocumentSigners
    {
        return $this->model
            ->where('document_id', $documentId)
            ->get();
    }

    public function markAsSigned(int $signerId, array $meta = []): bool
    {
        return $this->model
            ->where('id', $signerId)
            ->update([
                'status'    => 'signed',
                'signed_at'=> now(),
                'meta'      => $meta,
            ]) > 0;
    }
}
