<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('backend.v_login.login');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email','password'))) {

            if (Auth::user()->status == 0) {
                Auth::logout();
                return back()->with('error','Status User tidak aktif');
            }

            return redirect('/backend/beranda');
        }

        return back()->with('error','Login Gagal');
    }   

    public function logout()
    {
        Auth::logout();
        return redirect('/backend/login');
    }
}