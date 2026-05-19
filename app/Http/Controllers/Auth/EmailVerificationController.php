<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\User;

class EmailVerificationController extends Controller
{
    /**
     * Показать страницу с уведомлением о необходимости подтверждения email
     */
    public function notice()
    {
        if (auth()->user()->hasVerifiedEmail()) {
            return redirect('/dashboard')->with('info', __('Your email is already verified'));
        }
        
        return view('auth.verify-email');
    }

    /**
     * Подтверждение email по ссылке из письма
     */
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();
        
        // Уведомление админам о подтверждении email
        $admins = User::getAdmins();
        foreach ($admins as $admin) {
            if ($admin->id !== auth()->id()) {
                $admin->addNotification(
                    __('Email Verification'),
                    __('User :name has verified their email address.', ['name' => auth()->user()->name]),
                    'success'
                );
            }
        }
        
        return redirect('/dashboard')->with('success', __('Email successfully verified!'));
    }

    /**
     * Отправить ссылку для подтверждения повторно
     */
    public function sendVerification(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', __('Verification link sent again!'));
    }
}