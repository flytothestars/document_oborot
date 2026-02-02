<?php

namespace App\Http\Controllers\Api;

use App\Actions\UploadDocumentAction;
use App\DTO\UploadDocumentInputDTO;
use App\DTO\UploadDocumentOutputDTO;
use App\Helpers\ApiResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadDocumentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    public function __construct(
        private UploadDocumentAction $uploadDocumentAction
    ) {}

    /**
     * Загрузка документа
     */
    public function upload(UploadDocumentRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $user = $request->user; // Добавлено middleware
            
            // Создаем DTO из запроса
            $inputDTO = UploadDocumentInputDTO::fromRequest(
                $validated,
                $request->file('file'),
                $user->id
            );

            // Выполняем действие загрузки
            $outputDTO = $this->uploadDocumentAction->execute($inputDTO);

            return ApiResponseHelper::success('Документ успешно загружен', $outputDTO->toArray(), 201);

        } catch (\Exception $e) {
            Log::error('API upload document error', [
                'error' => $e->getMessage(),
                'user_id' => $request->user->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponseHelper::serverError('Ошибка при загрузке документа: ' . $e->getMessage());
        }
    }

    /**
     * Получение документа по ID
     */
    public function show(int $id, Request $request): JsonResponse
    {
        try {
            $user = $request->user;

            // Здесь можно добавить проверку прав доступа к документу
            // Пока оставим простую версию

            return ApiResponseHelper::success('Функция получения документа по ID', ['id' => $id]);

        } catch (\Exception $e) {
            Log::error('API show document error', [
                'error' => $e->getMessage(),
                'document_id' => $id,
                'user_id' => $request->user->id ?? null
            ]);

            return ApiResponseHelper::serverError('Ошибка при получении документа');
        }
    }
}