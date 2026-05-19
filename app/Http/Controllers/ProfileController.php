<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Показать форму редактирования профиля
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Обновить профиль пользователя (вместе с аватаром)
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Валидация
        $validator = validator($request->all(), [
            'name'   => 'required|string|max:255',
            'email'  => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'avatar' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
        ], [
            'avatar.image' => __('The file must be an image.'),
            'avatar.mimes' => __('Supported formats: JPEG, PNG, GIF, WEBP, SVG.'),
            'avatar.max'   => __('The file size must not exceed 2 MB.'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Обновляем имя и email
        $user->name  = $request->name;
        $user->email = $request->email;

        // Обновляем аватар, если загружен
        if ($request->hasFile('avatar')) {
            // Удаляем старый аватар
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }

            // Сохраняем новый аватар
            $avatarFile = $request->file('avatar');
            $extension  = $avatarFile->getClientOriginalExtension();
            $avatarName = time() . '_' . $user->id . '.' . $extension;
            $avatarFile->move(public_path('avatars'), $avatarName);
            $user->avatar = '/avatars/' . $avatarName;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => __('Profile updated successfully!'),
            'user'    => [
                'name'  => $user->name,
                'email' => $user->email,
            ],
            'avatar'  => $user->avatar,
        ]);
    }

    /**
     * Показать форму смены пароля
     */
    public function passwordForm()
    {
        $user = Auth::user();
        return view('profile.password', compact('user'));
    }

    /**
     * Обновить пароль пользователя
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        // Проверяем, что текущий пароль правильный
        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => __('Current password is incorrect')]);
        }

        // Обновляем пароль
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile.edit')->with('success', __('Password changed successfully!'));
    }

    /**
     * Показать форму удаления аккаунта
     */
    public function deleteForm()
    {
        $user = Auth::user();
        return view('profile.delete', compact('user'));
    }

    /**
     * Удалить аккаунт пользователя
     */
    public function destroyAccount(Request $request)
    {
        $user = Auth::user();

        // Проверяем пароль для подтверждения
        $request->validate([
            'password' => 'required',
        ]);

        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => __('Password is incorrect')]);
        }

        // Удаляем аватар, если есть
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }

        // Выходим и удаляем пользователя
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', __('Your account has been successfully deleted. Sorry to see you go 😢'));
    }
}