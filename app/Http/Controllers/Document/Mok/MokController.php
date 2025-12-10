<?php

namespace App\Http\Controllers\Document\Mok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MokController extends Controller
{
    public function iframe()
    {
        $student = (object) [
            'fio' => 'Иван Иванов',
            'kurs' => '2',
            'faculty' => 'Информатика',
        ];

        return view('document.mok.iframe', compact('student'));
    }
}
