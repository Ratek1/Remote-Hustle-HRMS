<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    // Show Employee login form
    public function showLoginForm()
    {
        return view('employee.login'); // create this file
    }

    // Handle Employee login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials) && auth()->user()->role === 'Employee') {
            return redirect()->route('employee.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials or not an Employee user.']);
    }

    // Employee Dashboard
    public function index()
    {
        return view('employee.dashboard'); // create this file
    }
}