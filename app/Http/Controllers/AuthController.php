<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        if (Auth::check()) {
            return response()->json(['message' => 'Please log out before creating another account.'], 409);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL][\pL .\'-]*$/u'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email', 'not_in:haya@gmail.com'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+() .-]{7,30}$/'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        return response()->json([
            'message' => 'Registration successful. Please log in with your new account.',
            'user' => $this->publicUser($user),
        ], 201);
    }

    public function login(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (!$user || !Auth::attempt(['email' => $email, 'password' => $validated['password']])) {
            $field = $email === 'haya@gmail.com' ? 'password' : 'email';
            throw ValidationException::withMessages([
                $field => [$field === 'password' ? 'Try again. Admin password is incorrect.' : 'No matching registered account. Please register first or check your login details.'],
            ]);
        }

        $request->session()->regenerate();
        return response()->json(['message' => 'Login successful.', 'user' => $this->publicUser(Auth::user())]);
    }

    public function account()
    {
        return response()->json(['user' => $this->publicUser(Auth::user())]);
    }

    public function adminUsers()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);
        return response()->json([
            'users' => User::query()->select('id', 'name', 'email', 'phone', 'role', 'created_at')->latest()->get(),
            'total' => User::count(),
            'customers' => User::where('role', 'customer')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out successfully.', 'csrf_token' => $request->session()->token()]);
    }

    private function publicUser(?User $user): ?array
    {
        if (!$user) return null;
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone, 'role' => $user->role];
    }
}
