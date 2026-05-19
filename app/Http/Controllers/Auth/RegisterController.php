<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Показать форму регистрации
    public function create()
    {
        return view('auth.register');
    }

    // Обработать регистрацию
    public function store(Request $request)
    {
        // 1. Валидация
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // 2. Создание пользователя
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Отправляем письмо для подтверждения email
        $user->sendEmailVerificationNotification();

        // Создаем приветственное уведомление
        $user->addNotification(
            __('Welcome!'),
            __('Thank you for registering on our website.'),
            'success'
        );

        // Создаем уведомление для всех админов
        // Уведомление для всех админов (кроме самого себя, если админ регистрируется)
        $admins = User::getAdmins();
        foreach ($admins as $admin) {
            if ($admin->id !== $user->id) { // Не отправляем себе, если админ сам регистрируется
                $admin->addNotification(
                    __('New user!'),
                    __("User :name (:email) has just registered on the website.", [
                        'name' => $user->name,
                        'email' => $user->email
                    ]),
                    'info',
                    ['user_id' => $user->id]
                );
            }
        }

        // 3. Автоматический вход после регистрации
        auth()->login($user);

        // 4. Редирект
        return redirect('/dashboard')->with('success', __('Welcome, :name!', ['name' => $user->name]));
    }
}