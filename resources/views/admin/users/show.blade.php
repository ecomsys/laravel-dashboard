@extends('layouts.app')

@section('title', __('User: :name', ['name' => $user->name]))

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ __('User profile') }}</h1>
                <p class="text-gray-500 mt-1">{{ __('Detailed information about the user') }}</p>
            </div>
            <a href="{{ route('admin.users') }}" class="text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                <x-lucide-arrow-left class="w-4 h-4" />
                {{ __('Back to users') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Левая колонка: Основная информация -->
        <div class="space-y-6">
            <!-- Карточка пользователя -->
            <x-ui.card>
                <div class="flex flex-col items-center text-center">
                    <x-avatar src="{{ $user->avatar }}" name="{{ $user->name }}" size="xl" />
                    <h2 class="mt-4 text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    
                    <div class="mt-3">
                        @if($isOnline)
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                {{ __('Online') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                {{ __('Offline') }}
                            </span>
                        @endif
                        
                        <span class="inline-block ml-2 px-2 py-1 rounded-full text-xs {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $user->role === 'admin' ? __('Administrator') : __('User') }}
                        </span>
                        
                        @if(!$user->hasVerifiedEmail())
                            <span class="inline-block ml-2 px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">
                                {{ __('Unverified') }}
                            </span>
                        @endif
                    </div>
                </div>
            </x-ui.card>

            <!-- Статистика -->
            <x-ui.card>
                <div class="flex items-center gap-2 mb-4">
                    <x-lucide-bar-chart-3 class="w-5 h-5 text-gray-500" />
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Statistics') }}</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ __('Registration date') }}</span>
                        <span class="font-medium">{{ $user->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ __('On site') }}</span>
                        <span class="font-medium">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                    @if($user->last_login_at)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ __('Last login') }}</span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ __('Notifications') }}</span>
                        <span class="font-medium">{{ $notificationsCount }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ __('Unread') }}</span>
                        <span class="font-medium text-yellow-600">{{ $unreadNotificationsCount }}</span>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Правая колонка: Активность и сессии -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Активные сессии -->
            <x-ui.card>
                <div class="flex items-center gap-2 mb-4">
                    <x-lucide-monitor class="w-5 h-5 text-gray-500" />
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Active sessions') }}</h3>
                </div>
                
                @if($sessions->count() > 0)
                    <div class="space-y-3">
                        @foreach($sessions as $session)
                        <div class="flex items-start justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-start gap-3">
                                <div class="mt-1">
                                    <x-lucide-laptop class="w-5 h-5 text-gray-500" />
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $session->ip_address ?? 'IP не определен' }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ Str::limit($session->user_agent ?? 'Unknown device', 60) }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ __('Last activity') }}: {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            @if($session->id !== session()->getId())
                            <form method="POST" action="{{ route('admin.sessions.destroy', $session->id) }}"
                                  onsubmit="return confirm('{{ __('Terminate this session?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition" title="{{ __('Terminate session') }}">
                                    <x-lucide-x-circle class="w-5 h-5" />
                                </button>
                            </form>
                            @else
                                <span class="text-xs text-green-600">{{ __('Current session') }}</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        <x-lucide-monitor-off class="w-8 h-8 mx-auto text-gray-300 mb-2" />
                        <p class="text-sm">{{ __('No active sessions') }}</p>
                    </div>
                @endif
            </x-ui.card>

            <!-- Последние действия (уведомления) -->
            <x-ui.card>
                <div class="flex items-center gap-2 mb-4">
                    <x-lucide-bell class="w-5 h-5 text-gray-500" />
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Recent notifications') }}</h3>
                    <a href="{{ route('admin.users') }}" class="text-xs text-blue-500 hover:underline ml-auto">
                        {{ __('Manage user') }}
                    </a>
                </div>
                
                @if($user->notifications()->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($user->notifications()->latest()->take(5)->get() as $notification)
                        <div class="py-3 flex items-start gap-3">
                            <div class="mt-0.5">
                                @if($notification->type === 'success')
                                    <x-lucide-check-circle class="w-4 h-4 text-green-500" />
                                @elseif($notification->type === 'warning')
                                    <x-lucide-alert-triangle class="w-4 h-4 text-yellow-500" />
                                @elseif($notification->type === 'danger')
                                    <x-lucide-x-circle class="w-4 h-4 text-red-500" />
                                @else
                                    <x-lucide-info class="w-4 h-4 text-blue-500" />
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">{{ $notification->title }}</p>
                                <p class="text-xs text-gray-500">{{ $notification->message }}</p>
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        <x-lucide-inbox class="w-8 h-8 mx-auto text-gray-300 mb-2" />
                        <p class="text-sm">{{ __('No notifications') }}</p>
                    </div>
                @endif
            </x-ui.card>

            <!-- Действия -->
            <x-ui.card class="border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-red-600">{{ __('Danger zone') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Permanently delete this user account') }}</p>
                    </div>
                    @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('{{ __('Are you sure you want to delete this user? This action cannot be undone!') }}')">
                            @csrf
                            @method('DELETE')
                            <x-ui.button variant="destructive" size="sm" type="submit">
                                <x-lucide-trash-2 class="w-4 h-4 mr-1" />
                                {{ __('Delete user') }}
                            </x-ui.button>
                        </form>
                    @else
                        <span class="text-gray-400 text-sm">{{ __('Cannot delete yourself') }}</span>
                    @endif
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection