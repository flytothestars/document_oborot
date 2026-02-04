<?php

namespace App\DTO;

use App\Models\DocumentFiles;
use App\Models\Documents;

class UploadDocumentOutputDTO
{
    public function __construct(
        public int $uid,
        public string $fileUrl,
        public string $viewUrl,
        public string $createdAt
    ) {}

    public static function fromDocument(Documents $document, DocumentFiles $documentFile): self
    {
        return new self(
            uid: $document->uid,
            fileUrl: $documentFile->file_path,
            viewUrl: route('document.view', ['uid' => $document->uid]),
            createdAt: $document->created_at->toISOString()
        );
    }

    public function toArray(): array
    {
        return [
            'uid' => $this->uid,
            'file_url' => $this->fileUrl,
            'view_url' => $this->viewUrl,
            'created_at' => $this->createdAt,
        ];
    }
}