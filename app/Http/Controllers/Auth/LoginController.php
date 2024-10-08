<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

        // Mengambil input name dan password untuk login
        $credentials = $request->only('name', 'password'); 

        // Cek apakah autentikasi berhasil
        if (Auth::attempt($credentials)) {
            // Jika berhasil, redirect ke halaman home dengan pesan success
            return redirect()->intended('home')->with('success', 'Login berhasil');
        }

        // Jika gagal, redirect kembali ke halaman login dengan pesan error
        return redirect()->back()->with('error', 'Login gagal, periksa kembali username dan password Anda.');
    }

    public function logout()
    {
        // Logout user
        Auth::logout();
        // Redirect ke halaman login setelah logout
        return redirect('login')->with('success', 'Logout berhasil');
    }
}
