<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    // Show login page
    public function showLogin() {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // role-based redirect
            if (Auth::user()->role === 'Admin') {
                return redirect()->route('leaveRequests.index')->with('success','Welcome Admin!');
            } else {
                return redirect()->route('leaves.myLeaves')->with('success','Welcome Employee!');
            }
        }

        return back()->with('error','Invalid login credentials');
    }


    // Show register page
    public function showRegister() {
        return view('auth.register');
    }

    // Handle register + assign role
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:Admin,Employee', 
        ]);

        // save role directly in users table
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->role = $data['role'];   
        $user->save();

        Auth::login($user);

        // redirect based on role
        if ($user->role === 'Admin') {
            return redirect()->route('leaveRequests.index')->with('success','Admin account created!');
        } else {
            return redirect()->route('leaves.myLeaves')->with('success','Employee account created!');
        }
    }


    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success','Logged out');
    }
}
