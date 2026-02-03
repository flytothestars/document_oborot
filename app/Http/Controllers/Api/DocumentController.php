<?php

namespace App\Http\Controllers\Api;

use App\Actions\UploadDocumentAction;
use App\DTO\UploadDocumentInputDTO;
use App\DTO\UploadDocumentOutputDTO;
use App\Helpers\ApiResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    public function __construct(
        private UploadDocumentAction $uploadDocumentAction
    ) {}

    /**
     * Загрузка документа
     */
    public function upload(Request $request): JsonResponse
    {
            
        // try {
            $validator = Validator::make($request->all(), [
                'initiator_fio' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'singers' => 'required|array',
                'singers.*.fio' => 'required|string|max:255',
                'singers.*.iin' => 'required|string|size:12|regex:/^[0-9]+$/',
                'singers.*.phone' => 'required|string|max:20',
                'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            ]);            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }            
            $validated = $validator->validated();
            $inputDTO = UploadDocumentInputDTO::fromRequest(
                $validated,
                $request->file('file'),
                $request->organization->id
            );

            // // Выполняем действие загрузки
            $outputDTO = $this->uploadDocumentAction->execute($inputDTO);

            return ApiResponseHelper::success('Документ успешно загружен', 'asd', 201);

        // } catch (\Exception $e) {
        //     Log::error('API upload document error', [
        //         'error' => $e->getMessage(),
        //         'user_id' => $request->user->id ?? null,
        //         'trace' => $e->getTraceAsString()
        //     ]);

        //     return ApiResponseHelper::serverError('Ошибка при загрузке документа: ' . $e->getMessage());
        // }
    }

}