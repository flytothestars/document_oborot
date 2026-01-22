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

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ФИО</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $document->full_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">ИИН</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $document->iin }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Номер телефона</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $document->phone_number }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Название документа</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $document->title }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Размер файла</label>
                            <p class="mt-1 text-sm text-gray-900">{{ number_format($document->file_size / 1024, 2) }} KB</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Тип файла</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $document->mime_type }}</p>
                        </div>

                        <div class="pt-4">
                            <a href="{{ $document->file_url }}"
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Скачать файл
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Правая колонка - просмотр файла -->
                <div class="lg:w-2/3 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Просмотр документа</h2>

                    <div class="bg-white border rounded-lg p-4 min-h-96">
                        @php
                            $fileExtension = strtolower(pathinfo($document->file_name, PATHINFO_EXTENSION));
                        @endphp

                        @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                            <!-- Изображения -->
                            <div class="flex justify-center">
                                <img src="{{ $document->file_url }}"
                                     alt="{{ $document->file_name }}"
                                     class="max-w-full max-h-96 object-contain rounded-lg shadow">
                            </div>
                        @elseif($fileExtension === 'pdf')
                            <!-- PDF файлы -->
                            <div class="w-full h-96">
                                <iframe src="{{ $document->file_url }}"
                                        class="w-full h-full border rounded-lg"
                                        title="PDF Viewer">
                                    Ваш браузер не поддерживает просмотр PDF файлов.
                                    <a href="{{ $document->file_url }}" target="_blank">Скачать PDF</a>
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
                                <a href="{{ $document->file_url }}"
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