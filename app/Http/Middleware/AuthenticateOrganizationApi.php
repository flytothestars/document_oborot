<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\OrganizationApiToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateOrganizationApi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Получаем токен из заголовка
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'error' => 'API token is required'
            ], 401);
        }

        // Ищем токен
        $apiToken = OrganizationApiToken::checkToken($token);
        
        if (!$apiToken) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid or expired API token'
            ], 401);
        }
        if ($apiToken->organization->users->isNotEmpty()) {
            Auth::setUser($apiToken->organization->users->first());
        }
        // Проверяем IP
        // if (!$apiToken->isIpAllowed($request->ip())) {
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'IP address not allowed'
        //     ], 403);
        // }

        // Проверяем User-Agent
        // if (!$apiToken->isUserAgentAllowed($request->userAgent())) {
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'User-Agent not allowed'
        //     ], 403);
        // }

        // Rate limiting
        // $rateLimitKey = 'org_api_token:' . $apiToken->id . ':' . $request->ip();
        // if (RateLimiter::tooManyAttempts($rateLimitKey, $apiToken->rate_limit)) {
        //     return response()->json([
        //         'success' => false,
        //         'error' => 'Too many requests',
        //         'retry_after' => RateLimiter::availableIn($rateLimitKey)
        //     ], 429);
        // }
        // RateLimiter::hit($rateLimitKey);

        // Привязываем организацию и токен к запросу
        $request->merge([
            'organization' => $apiToken->organization,
            'organization_api_token' => $apiToken
        ]);

        // Обновляем время последнего использования
        $apiToken->markAsUsed();

        return $next($request);
    }
}
