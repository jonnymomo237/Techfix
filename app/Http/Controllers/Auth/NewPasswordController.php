<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            $reset = PasswordResetCode::where('email', $request->email)
                ->where('code', $request->code)
                ->where('expires_at', '>', now())
                ->first();

            if (! $reset) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['code' => __('The provided verification code is invalid or expired.')]);
            }

            $user = User::where('email', $request->email)->first();
            if (! $user) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => __('No account was found for this email address.')]);
            }

            $user->forceFill([
                'password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));

            PasswordResetCode::where('email', $request->email)->delete();

            return redirect()->route('login')->with('status', __('Your password has been reset successfully. You may now login.'));
        } catch (QueryException $exception) {
            return back()->with('error', 'Database service is temporarily unavailable. Please try again later.');
        }
    }
}
