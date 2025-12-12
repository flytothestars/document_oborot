@extends('layouts.app')

@section('title', 'Загрузка...')

@section('content')
<div class="flex flex-col items-center justify-center h-[70vh]">
    <!-- Анимированный loader -->
    <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-blue-500 border-solid mb-4"></div>
    <p class="text-gray-700 text-lg">Подождите, идёт загрузка...</p>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Делает запрос к action, который вернёт URL для редиректа
        fetch('{{ route("loader.redirect") }}')
            .then(response => response.json())
            .then(data => {
                if(data.url) {
                    window.location.href = data.url; // редирект
                }
            })
            .catch(err => {
                console.error('Ошибка при получении URL:', err);
            });
    });
</script>
@endpush
