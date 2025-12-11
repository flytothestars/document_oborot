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
        Auth::shouldUse('moodle');

        if (Auth::check()) {
            return $next($request);
        }

        $token = $request->query('token') ?? $request->header('Authorization');
        $sesskey = $request->query('sesskey') ?? $request->header('X-Session-Key');

        if (!$token || !$sesskey) {
            $token = session('moodle_token');
            $sesskey = session('moodle_sesskey');

            if (!$token || !$sesskey) {
                return response()->json(['error' => 'Token missing'], 401);
            }
        }

        $user = $this->moodle->validateToken($token, $sesskey);

        if (!$user) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        session([
            'moodle_token' => $token,
            'moodle_sesskey' => $sesskey
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $next($request);
    }
}
