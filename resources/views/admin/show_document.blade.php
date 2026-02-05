@extends('layouts.app')

@section('title', 'Просмотр документа')

@section('content')
<div class="container py-4">

    {{-- Заголовок документа --}}
    <h2 class="mb-4 fw-bold">{{ $document->title }}</h2>

    {{-- Основная информация --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-2">
            <strong>Организация:</strong> {{ $document->organization->name ?? '-' }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Статус:</strong> 
            <span class="badge bg-{{ $document->status->slug == 'fully_signed' ? 'success' : 'primary' }}">
                {{ $document->status->name ?? '-' }}
            </span>
        </div>
        <div class="col-md-6 mb-2">
            <strong>Инициатор:</strong> {{ $document->initiator ?? '-' }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Создано:</strong> {{ $document->created_at->format('d.m.Y H:i') }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Обновлено:</strong> {{ $document->updated_at->format('d.m.Y H:i') }}
        </div>
    </div>

    {{-- Файлы документа --}}
    <div class="mb-5">
        <h5 class="fw-semibold mb-3">Файлы</h5>
        <div class="list-group">
            @foreach($files as $file)
                <a href="{{ $file->file_path }}" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    {{ $file->title }}
                    <span class="badge bg-secondary rounded-pill">{{ number_format($file->file_size / 1024, 2) }} KB</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Хронология подписантов --}}
    <div>
        <h5 class="fw-semibold mb-3">Хронология подписантов</h5>
        <ul class="timeline">
            @foreach($signers as $signer)
            <li class="timeline-item mb-4">
                <span class="timeline-badge {{ $signer->status_id == 6 ? 'bg-success' : 'bg-primary' }}"></span>
                <div class="timeline-panel p-3 border rounded">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div><strong>ФИО:</strong>{{ $signer->fio }}</div>
                        <div><strong>Телефон:</strong>{{ $signer->phone }}</div>
                        <div><strong>ИИН:</strong>{{ $signer->iin }}</div>
                        <small class="text-muted">{{ $signer->updated_at?->format('d.m.Y H:i') ?? '-' }}</small>
                    </div>
                    <div>
                        <span class="badge bg-{{ $signer->status_id == 6 ? 'success' : 'secondary' }}">
                            {{ $signer->status?->name ?? 'Не подписано' }}
                        </span>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- Bootstrap Timeline CSS --}}
<style>
.timeline {
    list-style: none;
    padding-left: 0;
    position: relative;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 4px;
    background: #dee2e6;
}
.timeline-item {
    position: relative;
    margin-left: 40px;
}
.timeline-badge {
    position: absolute;
    left: -32px;
    top: 10px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
}
.timeline-panel {
    background: #f8f9fa;
}
</style>

@endsection
