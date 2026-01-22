<?php

namespace App\Helpers;

class ApiResponseHelper
{
    /**
     * Создать успешный ответ
     *
     * @param string $message
     * @param mixed $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success(string $message, $data = null, int $statusCode = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Создать ответ с ошибкой
     *
     * @param string $message
     * @param mixed $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error(string $message, $data = null, int $statusCode = 400): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Создать ответ с ошибкой валидации
     *
     * @param array $errors
     * @return \Illuminate\Http\JsonResponse
     */
    public static function validationError(array $errors): \Illuminate\Http\JsonResponse
    {
        return self::error('Ошибка валидации', $errors, 422);
    }

    /**
     * Создать ответ с ошибкой авторизации
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function unauthorized(string $message = 'Неверный токен авторизации'): \Illuminate\Http\JsonResponse
    {
        return self::error($message, null, 401);
    }

    /**
     * Создать ответ с ошибкой "не найдено"
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function notFound(string $message = 'Ресурс не найден'): \Illuminate\Http\JsonResponse
    {
        return self::error($message, null, 404);
    }

    /**
     * Создать ответ с внутренней ошибкой сервера
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function serverError(string $message = 'Внутренняя ошибка сервера'): \Illuminate\Http\JsonResponse
    {
        return self::error($message, null, 500);
    }
}