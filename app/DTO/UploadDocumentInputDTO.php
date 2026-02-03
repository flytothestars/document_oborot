<?php

namespace App\DTO;

use Illuminate\Http\UploadedFile;

class UploadDocumentInputDTO
{
    /**
     * @param string $initiatorFio
     * @param string $title
     * @param UploadedFile $file
     * @param int $organizationId
     * @param array<int, array{fio: string, iin: string|null, phone: string|null}> $singers
     * @param string|null $description
     */
    public function __construct(
        public string $initiatorFio,
        public string $title,
        public UploadedFile $file,
        public int $organizationId,
        public array $singers,
        public ?string $description = null,
    ) {}

    /**
     * Создание DTO из запроса
     *
     * @param array $data Валидированные данные
     * @param UploadedFile $file Загруженный файл
     * @param int $organizationId ID организации
     */
    public static function fromRequest(array $data, UploadedFile $file, int $organizationId): self
    {
        return new self(
            initiatorFio: $data['initiator_fio'],
            title: $data['title'],
            file: $file,
            organizationId: $organizationId,
            singers: $data['singers'],
            description: $data['description'] ?? null,
        );
    }

    /**
     * Преобразование в массив (для логов или репозиториев)
     */
    public function toArray(): array
    {
        return [
            'initiator_fio' => $this->initiatorFio,
            'title' => $this->title,
            'file' => $this->file,
            'organization_id' => $this->organizationId,
            'description' => $this->description,
            'singers' => $this->singers,
        ];
    }
}
