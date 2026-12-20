<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        if (! config('google.client_id')) {
            return $this->fail('Google keys are missing in .env');
        }

        $state = Str::random(32);
        $request->session()->put('google_state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('google.client_id'),
            'redirect_uri' => url('google-callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $state = (string) $request->session()->pull('google_state');
        if (! $request->query('code') || $state === '' || ! hash_equals($state, (string) $request->query('state'))) {
            return $this->fail('Google login was cancelled or expired. Please try again.');
        }

        $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $request->query('code'),
            'client_id' => config('google.client_id'),
            'client_secret' => config('google.client_secret'),
            'redirect_uri' => url('google-callback'),
            'grant_type' => 'authorization_code',
        ])->json();

        if (empty($token['access_token'])) {
            return $this->fail($token['error_description'] ?? 'Google did not return a token');
        }

        $profile = Http::withToken($token['access_token'])
            ->get('https://openidconnect.googleapis.com/v1/userinfo')->json();

        if (empty($profile['email']) || empty($profile['email_verified'])) {
            return $this->fail('Google email is not verified');
        }

        $id = DB::table('users')->where('email', $profile['email'])->value('id')
            ?? DB::table('users')->insertGetId([
                'name' => $profile['name'] ?? $profile['email'],
                'email' => $profile['email'],
                'phone' => '',
                'password' => password_hash(Str::random(32), PASSWORD_DEFAULT),
            ]);

        $request->session()->regenerate();
        $request->session()->put('uid', $id);

        return redirect($request->session()->pull('next', '/'));
    }

    private function fail(string $message)
    {
        return redirect('/login')->withErrors(['google' => $message]);
    }
}
