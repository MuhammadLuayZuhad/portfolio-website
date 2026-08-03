<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if ($request->username === 'admin' && $request->password === '123') {
            session(['is_admin' => true]);
            return redirect('/admin/project');
        }

        return back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->forget('is_admin');
        return redirect('/admin/login');
    }
}