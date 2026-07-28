<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetCode;
use App\Models\User;
use App\Notifications\PasswordResetCodeNotification;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset code request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset code request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $email = $request->email;
            $user = User::where('email', $email)->first();

            if ($user) {
                $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

                PasswordResetCode::updateOrCreate(
                    ['email' => $email],
                    ['code' => $code, 'expires_at' => now()->addMinutes(30)]
                );

                $user->notify(new PasswordResetCodeNotification($code));
            }
        } catch (QueryException $exception) {
            return back()->with('error', 'Database service is temporarily unavailable. Please try again later.');
        }

        return back()->with('status', __('If your email is registered, a password reset code has been sent.'));
    }
}
