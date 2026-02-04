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
     * @param bool $sequential
     */
    public function __construct(
        public string $initiatorFio,
        public string $title,
        public UploadedFile $file,
        public int $organizationId,
        public array $singers,
        public bool $sequential = false,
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
            sequential: $data['sequential'] ?? false,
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
            'singers' => $this->singers,
            'sequential' => $this->sequential,
        ];
    }
}
