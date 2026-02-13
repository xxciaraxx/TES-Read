<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        // Define the admin access code (in production, store this in .env file)
        $adminAccessCode = 'TESRead2026Admin';
        $schoolName = 'tampugo elementary school';

        // Validate the incoming request
        $validated = $request->validate([
            'role' => ['required', 'in:teacher,admin'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->max(50)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'school_answer' => ['nullable', 'string'],
            'admin_code' => ['nullable', 'string'],
        ], [
            'role.required' => 'Please select a role.',
            'role.in' => 'Invalid role selected.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 50 characters.',
            'password.mixed_case' => 'Password must contain both uppercase and lowercase letters.',
            'password.numbers' => 'Password must contain at least one number.',
            'password.symbols' => 'Password must contain at least one special character.',
            'password.confirmed' => 'Password confirmation does not match.',
            'email.unique' => 'This email address is already registered.',
        ]);

        // Role-specific verification
        if ($validated['role'] === 'teacher') {
            // Verify teacher's school
            if (empty($validated['school_answer']) || 
                strtolower(trim($validated['school_answer'])) !== $schoolName) {
                return back()->withErrors([
                    'school_answer' => 'Incorrect school name. You must be from Tampugo Elementary School to register as a teacher.'
                ])->withInput();
            }
        } elseif ($validated['role'] === 'admin') {
            // Verify admin access code
            if (empty($validated['admin_code']) || $validated['admin_code'] !== $adminAccessCode) {
                return back()->withErrors([
                    'admin_code' => 'Invalid administrator access code. Only authorized administrators can register.'
                ])->withInput();
            }
        }

        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Redirect to login with success message
        return redirect()->route('login')->with('success', 'Account created successfully as ' . ucfirst($validated['role']) . '! Please sign in.');
    }

    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        // Validate the incoming request
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Redirect based on user role
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('teacher.dashboard');
            }
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}