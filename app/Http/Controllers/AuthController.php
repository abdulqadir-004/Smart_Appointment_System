<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    // Show login page
    public function showLogin() {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Email not registered. Please register first.');
        }

        if (password_verify($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_role' => $user->role ?? 'user' // default to 'user' if not set
            ]);

            if($user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Admin logged in successfully.');
            }

            return redirect('/dashboard')->with('success', 'Logged in successfully.');
        }

        return redirect('/login')->with('error', 'Invalid password.');
    }

    // Show register page
    public function showRegister() {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = password_hash($request->password, PASSWORD_DEFAULT);
        $user->role = 'user'; // default role
        $user->save();

        return redirect('/login')->with('success', 'Registration successful. You can now login.');
    }

    // User dashboard
    public function dashboard() {
    if (!session()->has('user_id')) {
        return redirect('/login')->with('error', 'Please login first.');
    }

    $user = User::with('appointments.service')->find(session('user_id'));
    if (!$user) {
        session()->flush();
        return redirect('/login')->with('error', 'User not found. Please login again.');
    }

    $services = \App\Models\Service::where('is_active', 1)->get();

    return view('dashboard', compact('user', 'services'));
    }


    // Admin dashboard
    public function adminDashboard() {
        if (!session()->has('user_id') || session('user_role') !== 'admin') {
            return redirect('/login')->with('error', 'Unauthorized access.');
        }

        $user = User::find(session('user_id'));
        return view('admin.dashboard', compact('user'));
    }

    // Logout
    public function logout() {
        session()->flush();
        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
