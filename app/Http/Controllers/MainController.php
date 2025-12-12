<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateUrlRequest;
use App\Actions\Main\GenerateAction;
use App\DTO\GenerateInDTO;

class MainController extends Controller
{
    public function generate(GenerateUrlRequest $request, GenerateAction $action) {
        // return $action(
        //     new GenerateInDTO(
        //         type: $request->get('document_type'),
        //         userId: $request->get('user_id')
        //     )
        // );
        return view('loader');
    }
}
