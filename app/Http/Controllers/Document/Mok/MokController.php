<?php

namespace App\Http\Controllers\Document\Mok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MokController extends Controller
{
    public function create()
    {
        // Hello world
        return view('document.mok.index');
    }
}
