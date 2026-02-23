<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;



class LoginController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('user.Login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'status' => 1   // ✅ only active users can login
        ])) {

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.index');
            }

            // if ($user->role === 'employee') {
            //     return redirect()->route('employee.dashboard');
            // }

            Auth::logout();
            return back()->withErrors(['email' => 'Invalid role']);
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or inactive user',
            'password' => 'Invalid Password'
        ]);
    }

    public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = auth()->user();

    // Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors([
            'current_password' => 'Current password is incorrect'
        ]);
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password changed successfully');
}

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
