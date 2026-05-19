<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * ШАГ 1: Показать форму, где пользователь вводит email
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * ШАГ 2: Отправить ссылку для сброса пароля
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Обрабатываем все возможные статусы
        switch ($status) {
            case Password::RESET_LINK_SENT:
                return back()->with('success', __('Password reset link sent to your email!'))->withInput();

            case Password::RESET_THROTTLED:
                return back()->withErrors(['email' => __('Too many attempts. Please wait a minute before trying again.')])->withInput();

            case Password::INVALID_USER:
                return back()->withErrors(['email' => __('User with this email was not found.')])->withInput();

            default:
                return back()->withErrors(['email' => __('Failed to send reset link. Please try again later.')])->withInput();
        }
    }

    /**
     * ШАГ 3: Показать форму, где пользователь вводит новый пароль
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * ШАГ 4: Сохранить новый пароль
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', __('Password changed successfully! Log in with your new password.'));
        }

        return back()->withErrors(['email' => __('Invalid link or email')]);
    }
}