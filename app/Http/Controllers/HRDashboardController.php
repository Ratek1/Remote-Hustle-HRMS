<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRDashboardController extends Controller
{
    // Show HR login form
    public function showLoginForm()
    {
        return view('hr.login'); // create this file
    }

    // Handle HR login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials) && auth()->user()->role === 'HR') {
            return redirect()->route('hr.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials or not an HR user.']);
    }

    // HR Dashboard
    public function index()
    {
        return view('hr.dashboard'); // create this file
    }
}