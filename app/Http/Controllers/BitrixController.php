<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class BitrixController extends Controller
{
    public function install(Request $request)
    {
        $clientId = config('bitrix.client_id');
        $redirectUri = route('bitrix.callback');

        $url = "https://{$request->get('domain')}/oauth/authorize/?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code";
        return redirect($url);
    }

    public function callback(Request $request)
    {
        $code = $request->get('code');
        $domain = $request->get('domain');

        $response = Http::asForm()->post("https://$domain/oauth/token/", [
            'grant_type' => 'authorization_code',
            'client_id' => config('bitrix.client_id'),
            'client_secret' => config('bitrix.client_secret'),
            'code' => $code,
            'redirect_uri' => route('bitrix.callback'),
        ]);

        $data = $response->json();

        DB::table('bitrix_tokens')->updateOrInsert(
            ['domain' => $domain],
            ['access_token' => $data['access_token'], 'refresh_token' => $data['refresh_token'], 'expires' => now()->addSeconds($data['expires_in'])]
        );

        return 'Приложение подключено!';
    }
}
