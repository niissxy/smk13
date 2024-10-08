<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    { 
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ],[
            'name.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);
        //  dd($request ->password);
        $credentials = $request->only('name', 'password'); 

        if (Auth::attempt($credentials)) {
            return response()->json([
                'success' => true,
                'message' => 'Berhasil Login'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Login Gagal!'
            ], 201);
        }

        //return redirect('login')->with('error', 'Login failed');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login');
    }

}