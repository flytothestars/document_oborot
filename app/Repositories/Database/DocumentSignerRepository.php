<?php

namespace App\Repositories\Database;

use App\Enums\SignerStatusEnum;
use App\Models\DocumentSigners;
use Illuminate\Support\Collection;
use App\Repositories\Interfaces\DocumentSignerInterface;

class DocumentSignerRepository implements DocumentSignerInterface
{
    public function __construct(
        private DocumentSigners $model
    ) {}

    public function create(array $signers, int $documentId): Collection
    {
        $created = collect();
        foreach ($signers as $index => $signer) {
            $created->push(
                $this->model->create([
                    'document_id' => $documentId,
                    'fio'         => $signer['fio'],
                    'iin'         => $signer['iin'] ?? null,
                    'phone'       => $signer['phone'] ?? null,
                    'order'       => $index + 1,
                    'status'      => SignerStatusEnum::PENDING->value,
                ])
            );
        }
        return $created;
    }

    public function findByDocument(int $documentId): ?DocumentSigners
    {
        return $this->model
            ->where('document_id', $documentId)
            ->get();
    }

    public function markAsSigned(int $signerIin, array $meta = []): bool
    {
        return $this->model
            ->where('iin', $signerIin)
            ->update([
                'status'    => SignerStatusEnum::SIGNED->value,
                'signed_at'=> now(),
                'meta'      => $meta,
            ]) > 0;
    }
}
