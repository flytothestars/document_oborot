<?php

namespace App\DTO;

use App\Models\Document;

class UploadDocumentOutputDTO
{
    public function __construct(
        public int $id,
        public string $fullName,
        public string $iin,
        public string $phoneNumber,
        public string $title,
        public string $fileUrl,
        public string $viewUrl,
        public string $createdAt
    ) {}

    public static function fromDocument(Document $document): self
    {
        return new self(
            id: $document->id,
            fullName: $document->full_name,
            iin: $document->iin,
            phoneNumber: $document->phone_number,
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
            'full_name' => $this->fullName,
            'iin' => $this->iin,
            'phone_number' => $this->phoneNumber,
            'title' => $this->title,
            'file_url' => $this->fileUrl,
            'view_url' => $this->viewUrl,
            'created_at' => $this->createdAt,
        ];
    }
}