<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function generate() {
        return response()->json([
            'url' => 'www.google.com'
        ]);
    }
}
