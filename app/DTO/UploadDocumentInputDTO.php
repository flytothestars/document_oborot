<?php

namespace App\DTO;

use Illuminate\Http\UploadedFile;

class UploadDocumentInputDTO
{
    public function __construct(
        public string $fullName,
        public string $iin,
        public string $phoneNumber,
        public string $title,
        public UploadedFile $file,
        public int $userId
    ) {}

    public static function fromRequest(array $data, UploadedFile $file, int $userId): self
    {
        return new self(
            fullName: $data['full_name'],
            iin: $data['iin'],
            phoneNumber: $data['phone_number'],
            title: $data['title'],
            file: $file,
            userId: $userId
        );
    }

    public function toArray(): array
    {
        return [
            'full_name' => $this->fullName,
            'iin' => $this->iin,
            'phone_number' => $this->phoneNumber,
            'title' => $this->title,
            'file' => $this->file,
            'user_id' => $this->userId,
        ];
    }
}