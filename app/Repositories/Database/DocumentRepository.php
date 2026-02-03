<?php

namespace App\Repositories\Database;

use App\Models\Documents;
use App\DTO\UploadDocumentInputDTO;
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