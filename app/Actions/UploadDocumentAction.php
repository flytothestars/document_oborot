<?php

namespace App\Actions;

use App\DTO\UploadDocumentInputDTO;
use App\DTO\UploadDocumentOutputDTO;
use App\Repositories\Interfaces\DocumentInterface;
use App\Repositories\Interfaces\DocumentFilesInterface;
use App\Repositories\Interfaces\DocumentSignerInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class UploadDocumentAction
{
    public function __construct(
        private DocumentInterface $documentRepository,
        private DocumentFilesInterface $documentFilesRepository,
        private DocumentSignerInterface $documentSignerRepository
    ) {}

    public function execute(UploadDocumentInputDTO $dto)
    {
        try {
            DB::beginTransaction();
                $document = $this->documentRepository->create($dto);
                $documentFile = $this->documentFilesRepository->store($dto->file, $document->id);
                $documentSigner = $this->documentSignerRepository->create($dto->singers, $dto->sequential, $document);
            DB::commit();

            Log::info('Document uploaded successfully', [
                'document_id' => $document->id,
                'organization_id' => $dto->organizationId,
                'iin' => $dto->initiatorFio,
            ]);
            return UploadDocumentOutputDTO::fromDocument($document);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Failed to upload document', [
                'organization_id' => $dto->organizationId,
                'iin' => $dto->initiatorFio,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}