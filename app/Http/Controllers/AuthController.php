<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {

        $response = Http::post(env('BACKEND_API_URL') . '/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $userData = $response->json();
            session([
                'api_token' => $userData['token'],
                'user' => $userData['user'],
            ]);
            return redirect()->route('dashboard')->with('success', 'Logged in successfully');
        }

        $errorMessage = $response->json('message') ?? 'Login failed. Please check your credentials and try again.';
        return back()->withErrors(['email' => $errorMessage]);
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {

        $response = Http::post(env('BACKEND_API_URL') . '/register', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
        ]);

        if ($response->successful()) {
            $userData = $response->json();
            session([
                'api_token' => $userData['token'],
                'user' => $userData['user'],
            ]);
            return redirect()->route('dashboard')->with('success', 'Registration successful');
        }
        $errorMessage = $response->json('message') ?? 'Registration failed. Please try again.';
        return back()->withErrors(['email' => $errorMessage]);
    }

    public function logout()
    {
        Http::withToken(session('api_token'))->post(env('BACKEND_API_URL') . '/logout');
        session()->flush();
        return redirect('/');
    }
}
