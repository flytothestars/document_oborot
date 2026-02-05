<?php

namespace App\Repositories\Database;

use App\Enums\SignerStatusEnum;
use App\Models\DocumentSigners;
use Illuminate\Support\Collection;
use App\Repositories\Interfaces\DocumentSignerInterface;
use App\Models\Documents;

class DocumentSignerRepository implements DocumentSignerInterface
{
    public function __construct(
        private DocumentSigners $model
    ) {}

    public function create(array $signers, bool $sequential, Documents $document): Collection
    {
        $created = collect();

        foreach ($signers as $index => $signer) {
            $created->push(
                $this->model->create([
                    'document_id' => $document->id,
                    'fio'         => $signer['fio'],
                    'iin'         => $signer['iin'] ?? null,
                    'phone'       => $signer['phone'] ?? null,
                    'order'       => $sequential ? $index + 1 : 1,
                    'status_id'      => SignerStatusEnum::PENDING->value,
                ])
            );
        }

        $approvers = $document->organization->users()->with('roles')->get()->filter(function ($user) {
            return $user->roles->contains('slug', 'approver');
        });

        foreach ($approvers as $index => $approver) {
            $order = $sequential ? count($signers) + $index + 1 : 1;
            $created->push(
                $this->model->create([
                    'document_id' => $document->id,
                    'fio'         => $approver->name,
                    'iin'         => null, // У пользователей может не быть ИИН
                    'phone'       => null, // У пользователей может не быть телефона
                    'order'       => $order,
                    'status_id'      => SignerStatusEnum::PENDING->value,
                ])
            );
        }

        return $created;
    }

    public function findByDocument(int $documentId): Collection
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
