@extends('layouts.app')

@section('title', 'Просмотр документа')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h1 class="text-2xl font-bold text-gray-800">{{ $document->title }}</h1>
                <p class="text-sm text-gray-600 mt-1">Загружен: {{ $document->created_at->format('d.m.Y H:i') }}</p>
            </div>

            <div class="flex flex-col lg:flex-row">
                <!-- Левая колонка - данные -->
                <div class="lg:w-1/3 bg-gray-50 p-6 border-r">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Информация о документе</h2>

                    {{-- Кнопки действий --}}
                    <div class="space-y-2">
                        <a href="{{ Storage::disk('minio')->temporaryUrl($files->file_path, now()->addMinutes(10)) }}"
                           target="_blank"
                           class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 mb-2">
                            Скачать файл
                        </a>
                        
                        <button class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 mb-2">
                            Подписать
                        </button>
                        <button class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Отклонить
                        </button>
                    
                    </div>

                    {{-- Список подписантов --}}
                    <div class="mt-6">
                        <h3 class="text-md font-semibold text-gray-800 mb-2">Подписанты</h3>
                        <ul class="space-y-2">
                            @foreach($signers as $signer)
                                <li class="flex items-center justify-between p-2 border rounded-md bg-gray-50">
                                    <span>{{ $signer->fio ?? 'Неизвестно' }}</span>
                                    <span class="text-xs px-2 py-1 rounded
                                        @if($signer->status_id === \App\Enums\SignerStatusEnum::SIGNED->value) bg-green-200 text-green-800
                                        @elseif($signer->status_id === \App\Enums\SignerStatusEnum::REJECTED->value) bg-red-200 text-red-800
                                        @else bg-gray-200 text-gray-800
                                        @endif">
                                        {{ $signer->status?->name ?? 'Ожидание' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Правая колонка - просмотр файла -->
                <div class="lg:w-2/3 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Просмотр документа</h2>

                    <div class="bg-white border rounded-lg p-4 min-h-96" style="width: 700px;height: 800px;">
                        @php
                            $fileExtension = strtolower(pathinfo($files->file_name, PATHINFO_EXTENSION));
                        @endphp

                        @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                            <!-- Изображения -->
                            <div class="flex justify-center">
                                <img src="{{ $files->file_path }}"
                                     alt="{{ $files->file_name }}"
                                     class="max-w-full max-h-96 object-contain rounded-lg shadow">
                            </div>
                        @elseif($fileExtension === 'pdf')
                            <!-- PDF файлы -->
                            <div class="w-full" style="height: 100%;">
                                @php
                                    $url = Storage::disk('minio')->temporaryUrl($files->file_path, now()->addMinutes(10));
                                @endphp

                                <iframe src="{{ $url }}"
                                        class="w-full h-full border rounded-lg"
                                        title="PDF Viewer"
                                        style="height: 100%;">
                                    Ваш браузер не поддерживает просмотр PDF файлов.
                                    <a href="{{ $files->file_path }}" target="_blank">Скачать PDF</a>
                                </iframe>
                            </div>

                        @else
                            <!-- Другие типы файлов -->
                            <div class="flex flex-col items-center justify-center h-64 text-gray-500">
                                <svg class="w-16 h-16 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm0 2h12v10H4V5z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-lg font-medium">Предпросмотр недоступен</p>
                                <p class="text-sm">Файл типа: {{ strtoupper($fileExtension) }}</p>
                                <a href="{{ $files->file_path }}"
                                   target="_blank"
                                   class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Открыть файл
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection