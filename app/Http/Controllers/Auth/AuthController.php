<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// Imports Laravel’s Auth system.Auth is used for logging in, logging out, checking user authentication.
// Imports Laravel’s password hashing system.Hash::make() converts plain password → encrypted password (for security).
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect('/employees');
        }

        return back()->with('error', 'Invalid email or password!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

public function register(Request $request)
{
    // Validate the request
    $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role' => 'required|in:user,admin',  // Ensure role is either 'user' or 'admin'
    ]);

    // Default to 'user' role
    $isAdmin = 0;

    // If the logged-in user is an admin, they can create an admin user
    if ($request->role === 'admin' && Auth::check() && Auth::user()->is_admin) {
        $isAdmin = 1;
    }

    // Create the user with the selected role
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'is_admin' => $isAdmin,  // Store the role
    ]);

    return redirect('/login')->with('success', 'Registered Successfully!');
}

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
