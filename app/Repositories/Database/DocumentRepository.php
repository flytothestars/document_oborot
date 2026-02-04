<?php

namespace App\Repositories\Database;

use App\Models\Documents;
use App\DTO\UploadDocumentInputDTO;
use App\Enums\DocumentStatusEnum;
use App\Repositories\Interfaces\DocumentFilesInterface;
use App\Repositories\Interfaces\DocumentInterface;
use Dom\Document;
use Illuminate\Support\Facades\Storage;

class DocumentRepository implements DocumentInterface
{
    public function __construct(
        private Documents $model,   
    ) {}

    public function create(UploadDocumentInputDTO $dto): Documents
    {
        $document = $this->model->create([
            'initiator' => $dto->initiatorFio,
            'title' => $dto->title,
            'organization_id' => $dto->organizationId,
            'status_id' => DocumentStatusEnum::SENT_FOR_SIGNATURE->value,
        ]);
        return $document;
    }

    public function findById(int $id): ?Documents
    {
        return $this->model;
    }

    public function findByIin(string $iin): ?Documents
    {
        return $this->model;
    }

    public function delete(int $id): bool
    {
        return $this->model->delete();
    }
}