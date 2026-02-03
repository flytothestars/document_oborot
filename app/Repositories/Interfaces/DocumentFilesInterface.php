<?php

namespace App\Repositories\Interfaces;

use Illuminate\Http\UploadedFile;
use App\Models\DocumentFiles;

interface DocumentFilesInterface
{
    public function store(UploadedFile $file, int $documentId): DocumentFiles;

    public function delete(int $id): bool;
}