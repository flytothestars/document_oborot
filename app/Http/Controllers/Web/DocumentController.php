<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Documents;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class DocumentController extends Controller
{
    /**
     * Показать документ с файлом и данными
     */
    public function show(string $uuid): View|Response
    {
        $document = Documents::where('uuid', $uuid)->first();
        $files = $document->files->first();
        $signers = $document->signers;
        if (!$document) {
            abort(404, 'Документ не найден');
        }
        // dd($files);
        return view('document.view', compact('document', 'files', 'signers'));
    }
}