<?php

namespace App\Actions;

use App\DTO\UploadDocumentInputDTO;
use App\DTO\UploadDocumentOutputDTO;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class UploadDocumentAction
{
    public function __construct(
        private DocumentRepositoryInterface $documentRepository
    ) {}

    public function execute(UploadDocumentInputDTO $dto): UploadDocumentOutputDTO
    {
        try {
            DB::beginTransaction();

            // Создаем документ через репозиторий
            $document = $this->documentRepository->create($dto);

            DB::commit();

            Log::info('Document uploaded successfully', [
                'document_id' => $document->id,
                'user_id' => $dto->userId,
                'iin' => $dto->iin,
            ]);

            return UploadDocumentOutputDTO::fromDocument($document);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to upload document', [
                'user_id' => $dto->userId,
                'iin' => $dto->iin,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}