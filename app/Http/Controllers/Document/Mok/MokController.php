<?php

namespace App\Http\Controllers\Document\Mok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MokController extends Controller
{
    public function iframe()
    {
        return view('document.mok.iframe');
    }
}
