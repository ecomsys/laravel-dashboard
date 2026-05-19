<?php
namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB; 

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Проверить, является ли пользователь администратором
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Получить всех администраторов
     */
    public static function getAdmins()
    {
        return self::where('role', 'admin')->get();
    }

    /**
     * Проверить, является ли пользователь обычным пользователем
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Уведомления
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    /**
     * Непрочитанные уведомления
     */
    public function unreadNotifications()
    {
        return $this->notifications()->where('is_read', false);
    }

    /**
     * Добавить уведомления
     */
    public function addNotification($title, $message, $type = 'info', $data = [])
    {
        return $this->notifications()->create([
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'data'    => $data,
        ]);
    }

    /**
     * Получаем ссылку на страницу зарегестрировавшегося пользователя для уведомления всем админам
     */
    public function getNotificationUrl()
    {
        // Если в уведомлении есть user_id, ведем на страницу пользователя в админке
        return $this->role === 'admin' ? route('admin.users') : null;
    }

    /**
     * Проверить, онлайн ли пользователь
     */
    public function isOnline()
    {
        // Находим сессию пользователя
        $session = DB::table('sessions')
            ->where('user_id', $this->id)
            ->where('last_activity', '>', now()->subMinutes(5)->timestamp)
            ->first();

        return ! is_null($session);
    }

/**
 * Получить всех онлайн пользователей
 */
    public static function getOnlineUsers()
    {
        $onlineUserIds = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>', now()->subMinutes(5)->timestamp)
            ->pluck('user_id')
            ->unique();

        return self::whereIn('id', $onlineUserIds)->get();
    }
}
