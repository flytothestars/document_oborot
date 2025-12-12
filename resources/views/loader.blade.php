@extends('layouts.app')

@section('title', 'Загрузка...')

@section('content')
<div class="flex flex-col items-center justify-center h-[70vh]">
    <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-blue-500 border-solid mb-4"></div>
    <p class="text-gray-700 text-lg">Подождите, идёт загрузка...</p>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const delay = Math.floor(Math.random() * 2000) + 1000;
        setTimeout(() => {
            window.location.href = '{{ $url }}';
        }, delay);
    });
</script>
@endpush
