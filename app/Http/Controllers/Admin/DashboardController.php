<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        $users = User::latest()->paginate(5);
        return view('admin.users', compact('users'));
    }

    public function sessions()
    {
        // Получаем все сессии с данными пользователей
        $sessions = DB::table('sessions')
            ->leftJoin('users', 'sessions.user_id', '=', 'users.id')
            ->select(
                'sessions.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.avatar as user_avatar'
            )
            ->orderBy('sessions.last_activity', 'desc')
            ->paginate(5);

        // Текущая сессия админа
        $currentSessionId = session()->getId();

        return view('admin.sessions', compact('sessions', 'currentSessionId'));
    }

    public function destroySession($id)
    {
        $session = DB::table('sessions')->where('id', $id)->first();

        // Не даем удалить свою сессию
        if ($id === session()->getId()) {
            return back()->with('error', __('You cannot terminate your own session'));
        }

        // Если сессия принадлежит пользователю, можно отправить уведомление
        if ($session && $session->user_id) {
            $user = \App\Models\User::find($session->user_id);
            if ($user) {
                $user->addNotification(
                    __('Session terminated'),
                    __('Your session has been terminated by the administrator'),
                    'warning'
                );
            }
        }

        DB::table('sessions')->where('id', $id)->delete();

        return back()->with('success', __('Session successfully terminated'));
    }

    public function destroyAllSessionsExceptCurrent()
    {
        $currentSessionId = session()->getId();
        $deletedCount     = DB::table('sessions')->where('id', '!=', $currentSessionId)->delete();

        return back()->with('success', __(':count sessions terminated', ['count' => $deletedCount]));
    }

    // МЕТОД ДЛЯ ИЗМЕНЕНИЯ РОЛИ
    public function updateRole(User $user)
    {
        $newRole = request('role');

        // Валидация
        if (! in_array($newRole, ['user', 'admin'])) {
            return response()->json(['success' => false, 'message' => __('Invalid role')], 422);
        }

        // Не даем изменить роль самому себе
        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => __('You cannot change your own role')], 422);
        }

        // Обновляем роль
        $user->role = $newRole;
        $user->save();

        return response()->json(['success' => true, 'role' => $newRole]);
    }

    // МЕТОД ДЛЯ УДАЛЕНИЯ ПОЛЬЗОВАТЕЛЯ
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', __('You cannot delete yourself'));
        }

        // Удаляем аватар, если есть
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', __('User deleted'));
    }

    /**
     * Показать информацию о пользователе
     */
    public function showUser(User $user)
    {
        // Получаем сессии пользователя
        $sessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->orderBy('last_activity', 'desc')
            ->get();

        // Последняя активность
        $lastSession = $sessions->first();
        $isOnline    = $user->isOnline();

        // Статистика уведомлений
        $notificationsCount       = $user->notifications()->count();
        $unreadNotificationsCount = $user->unreadNotifications()->count();

        return view('admin.users.show', compact('user', 'sessions', 'lastSession', 'isOnline', 'notificationsCount', 'unreadNotificationsCount'));
    }
}
