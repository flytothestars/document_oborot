<?php

namespace App\Repositories\Database;

use App\Models\Document;
use App\DTO\UploadDocumentInputDTO;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class DocumentRepository implements DocumentRepositoryInterface
{
    public function __construct(
        private Document $model
    ) {}

    public function create(UploadDocumentInputDTO $dto): Document
    {
        // Сохраняем файл в S3/MinIO
        $fileName = time() . '_' . $dto->file->getClientOriginalName();
        $filePath = $dto->file->storeAs('documents', $fileName, 's3');

        return $this->model->create([
            'full_name' => $dto->fullName,
            'iin' => $dto->iin,
            'phone_number' => $dto->phoneNumber,
            'title' => $dto->title,
            'file_path' => $filePath,
            'file_name' => $dto->file->getClientOriginalName(),
            'file_size' => $dto->file->getSize(),
            'mime_type' => $dto->file->getMimeType(),
            'user_id' => $dto->userId,
        ]);
    }

    public function findById(int $id): ?Document
    {
        return $this->model->find($id);
    }

    public function findByIin(string $iin): ?Document
    {
        return $this->model->where('iin', $iin)->first();
    }

    public function delete(int $id): bool
    {
        $document = $this->findById($id);

        if (!$document) {
            return false;
        }

        // Удаляем файл из S3/MinIO
        Storage::disk('s3')->delete($document->file_path);

        return $document->delete();
    }
}