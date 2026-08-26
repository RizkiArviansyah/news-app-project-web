<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{

public function login(Request $request)
{
    // Custom messages
    $messages = [
        'email-username.required' => 'Email atau username wajib diisi.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal harus terdiri dari 8 karakter.',
    ];

    // Validator rules
    $validator = Validator::make($request->all(), [
        'email-username' => 'required|string',
        'password' => 'required|string|min:8',
    ], $messages);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $loginType = filter_var($request->input('email-username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    $credentials = [
        $loginType => $request->input('email-username'),
        'password' => $request->input('password'),
    ];

    $remember = $request->has('remember-me');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->withErrors([
        'email-username' => 'Login gagal, periksan kembali email/username dan password',
    ])->withInput($request->only('email-username', 'remember-me'));
}

}
