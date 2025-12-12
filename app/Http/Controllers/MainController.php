<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateUrlRequest;
use App\Actions\Main\GenerateAction;
use App\DTO\GenerateInDto;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function generate(
        string $type,
        int $id,
        GenerateAction $action
    ) {
        $url = $action(
                new GenerateInDto(
                    type: $type,
                    userId: $id
                ))->url;
        return view('loader', compact('url'));
    }
}
