<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('hospitals.index');
        }
        return back()->withErrors([
            'message' => 'Invalid username or password.'
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.page');
    }
}
