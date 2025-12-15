<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Registrar;

class LoginController extends Controller
{


    public function showLogin()

    {

        return view('auth.login');
    }



    public function login(Request $request)

    {

        $credentials = $request->validate([

            'email' => 'required|email',

            'password' => 'required'

        ]);



        if (Auth::attempt($credentials)) {



            $user = Auth::user();   // ✅ Registrar MODEL

            $user->last_login_at = now();

            $user->save();          // ✅ WORKS NOW



            return redirect('/dashboard');
        }



        return back()->withErrors([

            'email' => 'Invalid credentials'

        ]);
    }



    public function logout()

    {

        Auth::logout();

        return redirect('/');
    }
}
