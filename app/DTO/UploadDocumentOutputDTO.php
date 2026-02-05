<?php

namespace App\DTO;

use App\Models\DocumentFiles;
use App\Models\Documents;

class UploadDocumentOutputDTO
{
    public function __construct(
        public string $uuid,
        public string $fileUrl,
        public string $viewUrl,
        public string $createdAt
    ) {}

    public static function fromDocument(Documents $document, DocumentFiles $documentFile): self
    {
        return new self(
            uuid: $document->uuid,
            fileUrl: $documentFile->file_path,
            viewUrl: route('document.view', ['uuid' => $document->uuid]),
            createdAt: $document->created_at->toISOString()
        );
    }

    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'file_url' => $this->fileUrl,
            'view_url' => $this->viewUrl,
            'created_at' => $this->createdAt,
        ];
    }
}