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
            return redirect('home')->with('success', 'Login success');
        }

        return redirect('login')->with('error', 'Login details are not valid');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login');
    }

}