<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        //Input validation
        //If validation fails, redirects back to previous page (reg form) and sends error flash data. This is done internally by the validate method
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        //Create user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login.show')->with('success', 'Registration successful! Please login.');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        //Find user by email
        $user = User::where('email', $request->email)->first();

        //Check if user exists and password is correct
        if($user && Hash::check($request->password, $user->password)) {
            //Store user_id in session
            Session::put('user_id', $user->id);
            return redirect()->route('tasks.index') ->with('success', 'Login successful!');
        }

        return back()->with('error', 'Invalid credentials. Log in again.');
    }

    public function logout() {
        Session::forget('user_id');
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
