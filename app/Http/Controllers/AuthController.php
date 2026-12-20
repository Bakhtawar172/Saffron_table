<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    private string $old = 'http://localhost/saffron-table';

    public function showLogin()
    {
        return view('auth.login', ['old' => $this->old, 'title' => 'Login']);
    }

    public function showRegister()
    {
        return view('auth.register', ['old' => $this->old, 'title' => 'Register']);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $user = DB::table('users')->where('email', $data['email'])->first();

        if (! $user || ! password_verify($data['password'], (string) $user->password)) {
            return back()->withErrors(['email' => 'Wrong email or password'])->withInput();
        }

        return $this->signIn($request, $user->id);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => ['required', 'regex:/^[0-9+\- ]{7,20}$/'],
            'password' => 'required|min:6',
        ]);
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        return $this->signIn($request, DB::table('users')->insertGetId($data));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('uid');
        $request->session()->regenerate();

        return redirect('/');
    }

    private function signIn(Request $request, int $id)
    {
        $request->session()->regenerate();
        $request->session()->put('uid', $id);

        return redirect($request->session()->pull('next', '/'));
    }
}
