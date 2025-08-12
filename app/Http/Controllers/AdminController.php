<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Simple admin authentication (you can modify this as needed)
        $adminUsername = 'admin';
        $adminPassword = 'admin123'; // In production, use proper password hashing

        if ($request->username === $adminUsername && $request->password === $adminPassword) {
            Session::put('admin_logged_in', true);
            Session::put('admin_username', $request->username);
            
            return redirect('/productManagement')->with('success', 'Welcome back, Admin!');
        }

        return back()->withErrors([
            'username' => 'Invalid credentials. Please try again.',
        ]);
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_username');
        
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
} 