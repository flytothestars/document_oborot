<?php

namespace App\Http\Middleware;

use App\Services\Moodle\ValidToken;
use Closure;
use Illuminate\Support\Facades\Auth;

class ValidateMoodleToken
{
    protected $moodle;

    public function __construct(ValidToken $moodle)
    {
        $this->moodle = $moodle;
    }

    public function handle($request, Closure $next)
    {
        // Устанавливаем guard
        Auth::shouldUse('moodle');
        
        // Если пользователь уже аутентифицирован в сессии, пропускаем
        if (Auth::check()) {
            return $next($request);
        }

        // Получаем токены из запроса
        $token = $request->query('token') ?? $request->header('Authorization');
        $sesskey = $request->query('sesskey') ?? $request->header('X-Session-Key');

        // Если нет токенов, проверяем, есть ли они в сессии (для последующих запросов)
        if (!$token || !$sesskey) {
            // Пробуем получить из сессии
            $token = session('moodle_token');
            $sesskey = session('moodle_sesskey');
            
            if (!$token || !$sesskey) {
                return response()->json(['error' => 'Token missing'], 401);
            }
        }

        // Валидируем токен
        $user = ValidToken::validateToken($token, $sesskey);

        if (!$user) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        // Сохраняем токены в сессии для последующих запросов
        session([
            'moodle_token' => $token,
            'moodle_sesskey' => $sesskey
        ]);

        // Аутентифицируем пользователя
        Auth::login($user);            
        
        // Регенерируем сессию для безопасности
        $request->session()->regenerate();

        return $next($request);
    }
}