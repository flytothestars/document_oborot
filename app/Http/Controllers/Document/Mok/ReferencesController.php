<?php

namespace App\Http\Controllers\Document\Mok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReferencesController extends Controller
{
    public function reference()
    {
        
        return view('document.mok.reference', compact('student'));
    }
}
