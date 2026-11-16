<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionsController extends Controller
{
    public function create(){
        return view('auth.login');
    }

    public function store(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        if(!Auth::attempt($credentials)){
            return back()
                ->withErrors(['email' => 'Sorry, those credentials do not match.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/ideas')->with('success', 'Welcome back!');
    }

    public function destroy(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
