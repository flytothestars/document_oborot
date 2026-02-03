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
    public function show(int $id): View|Response
    {
        $document = Documents::find($id);

        if (!$document) {
            abort(404, 'Документ не найден');
        }

        // Здесь можно добавить проверку прав доступа
        // Например, проверка что пользователь авторизован и имеет доступ к документу

        return view('document.view', compact('document'));
    }
}