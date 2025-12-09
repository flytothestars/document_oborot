<?php

namespace App\Services\Moodle;

use Illuminate\Support\Facades\Http;
use App\Models\Moodle\Token;
use App\Models\Moodle\PortalPersons;

class ValidToken
{
    public static function validateToken(string $token, string $sesskey): PortalPersons | bool
    {
        $token = Token::with('user')
            ->where('token', $token)
            ->where('sesskey', $sesskey)
            ->first();        
        
        if(!$token){
            return false;
        }
        if (!$token->user) {
            return false;
        }
        
        return $token->user;
    }

}