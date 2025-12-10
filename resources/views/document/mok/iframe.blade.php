@extends('layouts.app')

@section('content')
<h1 class="text-2xl mb-4">Создать документ</h1>

<div 
    data-vue-component="Editor" 
    data-props='{
        "content": "<p>Договор студента: {{ $student->fio }}</p>",
        "variables": @json([
            "fio" => $student->fio,
            "kurs" => $student->kurs,
            "faculty" => $student->faculty
        ])
    }'>
</div>
@endsection
