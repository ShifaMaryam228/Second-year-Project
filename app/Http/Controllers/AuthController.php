<?php

namespace App\Http\Controllers;

use App\Models\Institute;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle user registration

    public function register(Request $request)
    {
        $rules = [
            'account_type' => 'required|in:STUDENT,INSTITUTE',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email'),
            ],
            'password' => 'required|string|min:8|confirmed',
            'institute_name' => 'required_if:account_type,INSTITUTE|nullable|string|max:255',
            'address' => 'required_if:account_type,INSTITUTE|nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ];

        if ($request->input('account_type') === 'INSTITUTE') {
            $rules['email'][] = Rule::unique('institutes', 'email');
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated) {

            if ($validated['account_type'] === 'STUDENT') {

                User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'STUDENT',
                    'status' => 'ACTIVE',
                ]);

            } else {

                $institute = Institute::create([
                    'institute_name' => $validated['institute_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'],
                    'status' => 'PENDING',
                    'submitted_at' => now(),
                ]);

                User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'INSTITUTE_STAFF',
                    'status' => 'INACTIVE',
                    'institute_id' => $institute->id,
                ]);
            }
        });

        if ($validated['account_type'] === 'STUDENT') {
            return redirect('/login')
                ->with('success', 'Student registration successful. Please log in.');
        }

        return redirect('/login')
            ->with('success', 'Institute registration submitted successfully. Please wait for System Admin approval.');
    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle user login

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'role' => ['required', Rule::in(['INSTITUTE_STAFF', 'STUDENT'])],
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'role.in' => 'System administrator sign-in is disabled.',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'status' => 'ACTIVE',
        ])) {

            $user = Auth::user();

            // Check whether the selected role matches the database role
            if ($user->role !== $credentials['role']) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'role' => 'The selected role does not match your account.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            if ($user->role === 'INSTITUTE_STAFF') {
                return redirect('/institute/dashboard');
            }

            if ($user->role === 'STUDENT') {
                return redirect('/student/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or your account is inactive.',
        ])->onlyInput('email');
    }

    // Handle logout
    public function logout(Request $request)
    {
        $redirectRoute = Auth::user()?->role === 'SYSTEM_ADMIN' ? 'admin.login' : 'login';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($redirectRoute);
    }
}
