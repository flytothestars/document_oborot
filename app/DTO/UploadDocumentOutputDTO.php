<?php

namespace App\DTO;

use App\Models\Documents;

class UploadDocumentOutputDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $fileUrl,
        public string $viewUrl,
        public string $createdAt
    ) {}

    public static function fromDocument(Documents $document): self
    {
        return new self(
            id: $document->id,
            title: $document->title,
            fileUrl: $document->file_url,
            viewUrl: route('document.view', ['id' => $document->id]),
            createdAt: $document->created_at->toISOString()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'file_url' => $this->fileUrl,
            'view_url' => $this->viewUrl,
            'created_at' => $this->createdAt,
        ];
    }
}