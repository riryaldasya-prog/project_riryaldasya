<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
         if (session()->has('user')) {
           return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if($request->password == 'adminlab123'){
            return redirect()->route('dashboard')->with('success', 'Selamat datang!');
        }
        // $request->validate([
        //     'username' => 'required',
        //     'password' => 'required'
        // ]);

        // $user = User::where('username', $request->username)->first();

        // if ($user && Hash::check($request->password, $user->password)) {
        //     session(['user' => $user]);
        //     return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $user->nama . '!');
        // }

        return back()->with('error', 'Username atau password salah!')->withInput();
    }

    public function logout()
    {
        session()->forget('user');
        session()->flush();
        return redirect()->route('login')->with('success', 'Anda telah logout');
    }
}