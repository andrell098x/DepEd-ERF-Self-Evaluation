<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    function login(){
        return view('auth.login');
    }
    
    function loginUser(Request $request){
        $request->validate([
            'eNumber' => 'required',
            'password' => 'required',
        ]);

        // Try to find user by employee number
        $user = User::where('employee_number', $request->eNumber)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Login successful
            Auth::login($user);
            
            // Redirect based on user role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
            } else {
                return redirect()->route('dashboard')->with('success', 'Welcome back!');
            }
        } else {
            // Login failed
            return back()->withErrors([
                'login' => 'Invalid employee number or password.',
            ])->withInput($request->only('eNumber'));
        }
    }
    
    function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
    
    function profile(){
        $schools = \App\Models\School::orderBy('name')->get();
        return view('user.profile', compact('schools'));
    }
    
    function updateProfile(Request $request){
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'school_division' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        try {
            $user = Auth::user();
            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'school_division' => $request->school_division,
                'contact' => $request->contact,
                'email' => $request->email,
            ]);

            return redirect()->route('profile')->with('success', 'Profile updated successfully!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Profile update failed. Please try again.'])->withInput();
        }
    }
    
    function updatePassword(Request $request){
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('profile')->with('success', 'Password changed successfully!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Password update failed. Please try again.']);
        }
    }
    function register(){
        return view('auth.register');
    }
    function registerUser(Request $request){
        $request->validate([
            'employee_number' => 'required|unique:users,employee_number',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'school_division' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $user = User::create([
                'employee_number' => $request->employee_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'school_division' => $request->school_division,
                'contact' => $request->contact,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Redirect to login with success message
            return redirect()->route('login')->with('success', 'Registration successful! Please login.');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Registration failed. Please try again.'])->withInput();
        }
    }
}
