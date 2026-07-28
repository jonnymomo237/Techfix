<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->getDashboardRoute());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|unique:users',
            'phone'      => 'required|string|max:20',
            'city'       => 'required|string|max:100',
            'role'       => 'required|in:client,technician',   // admin NOT allowed via registration
            'password'   => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'name'       => $data['first_name'] . ' ' . $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'city'       => $data['city'],
            'role'       => $data['role'],
            'password'   => Hash::make($data['password']),
        ]);

        Auth::login($user);

        return redirect($user->getDashboardRoute())
            ->with('success', 'Welcome to TechFix! Your account has been created.');
    }
}
