<?php

namespace App\Repositories\Database;

use Throwable;
use App\Models\DocumentFiles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Interfaces\DocumentFilesInterface;

class DocumentFilesRepository implements DocumentFilesInterface
{

    private string $disk = 'minio';
    private string $directory = 'documents';

    public function __construct(
        private DocumentFiles $model
    ) {}

    
    public function store(UploadedFile $file, int $documentId): DocumentFiles
    {
        try {
            $path = Storage::disk($this->disk)
                ->put($this->directory, $file);

            if (!$path) {
                throw new \RuntimeException('Failed to store file in storage');
            }
        
            $documentFile = $this->model->create([
                'document_id' => $documentId,
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'file_path' => $file->store($this->directory, ['disk' => $this->disk]),
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_hash' => hash_file('sha256', $file->getRealPath()),
                'mime_type' => $file->getClientMimeType(),
            ]);

            return $documentFile;

        } catch (Throwable $e) {
            DB::rollBack();

            if (isset($path)) {
                Storage::disk($this->disk)->delete($path);
            }

            Log::error('Document file upload failed', [
                'document_id' => $documentId,
                'file_name'   => $file->getClientOriginalName(),
                'error'       => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        return true;
    }
}
