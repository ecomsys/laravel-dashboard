@extends('layouts.app')

@section('title', __('Admin Panel'))

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('Admin Panel') }}</h1>
        <p class="text-gray-500 mt-1">{{ __('Site and user management') }}</p>
    </div>

    <!-- Статистика (карточки) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <x-ui.card class="bg-gradient-to-br from-green-500 to-green-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">{{ __('Online users') }}</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::getOnlineUsers()->count() }}</p>
                </div>
                <div class="relative">
                    <x-lucide-users class="w-12 h-12 text-green-200 opacity-75" />
                    <span class="absolute top-0 right-0 w-3 h-3 bg-green-300 rounded-full animate-pulse"></span>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">{{ __('Total users') }}</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
                </div>
                <x-lucide-users class="w-12 h-12 text-blue-200 opacity-75" />
            </div>
        </x-ui.card>        

        <x-ui.card class="bg-gradient-to-br from-pink-500 to-pink-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">{{ __('Administrators') }}</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::where('role', 'admin')->count() }}</p>
                </div>
                <x-lucide-shield class="w-12 h-12 text-green-200 opacity-75" />
            </div>
        </x-ui.card>

        <x-ui.card class="bg-gradient-to-br from-purple-500 to-purple-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">{{ __('Regular users') }}</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::where('role', 'user')->count() }}</p>
                </div>
                <x-lucide-user class="w-12 h-12 text-purple-200 opacity-75" />
            </div>
        </x-ui.card>

        <x-ui.card class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">{{ __('New this week') }}</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::where('created_at', '>=', now()->subDays(7))->count() }}</p>
                </div>
                <x-lucide-calendar class="w-12 h-12 text-yellow-200 opacity-75" />
            </div>
        </x-ui.card>
    </div>

    <!-- Управление (карточки) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Управление пользователями -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <x-lucide-users class="w-5 h-5 text-blue-600" />
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('User Management') }}</h2>
                </div>
                <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:text-blue-700 hover:underline">
                    {{ __('All users') }} →
                </a>
            </div>
            <p class="text-gray-500 text-sm mb-4">
                {{ __('View, edit and manage user roles') }}
            </p>
            <div class="flex flex-col gap-2 mb-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Total') }}:</span>
                    <span class="font-semibold">{{ \App\Models\User::count() }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Administrators') }}:</span>
                    <span class="font-semibold">{{ \App\Models\User::where('role', 'admin')->count() }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Users') }}:</span>
                    <span class="font-semibold">{{ \App\Models\User::where('role', 'user')->count() }}</span>
                </div>
            </div>
            <a href="{{ route('admin.users') }}">
                <x-ui.button variant="outline" size="sm" class="w-full">
                    <x-lucide-eye class="w-4 h-4 mr-1" />
                    {{ __('Go to management') }}
                </x-ui.button>
            </a>
        </x-ui.card>

        <!-- Управление сессиями -->
        <x-ui.card>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <x-lucide-monitor class="w-5 h-5 text-purple-600" />
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('Session Management') }}</h2>
                </div>
                <a href="{{ route('admin.sessions') }}" class="text-sm text-blue-600 hover:text-blue-700 hover:underline">
                    {{ __('All sessions') }} →
                </a>
            </div>
            <p class="text-gray-500 text-sm mb-4">
                {{ __('View active user sessions, terminate suspicious sessions') }}
            </p>
            <div class="flex flex-col gap-2 mb-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Active sessions') }}:</span>
                    <span class="font-semibold">{{ \Illuminate\Support\Facades\DB::table('sessions')->count() }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Authenticated') }}:</span>
                    <span class="font-semibold">{{ \Illuminate\Support\Facades\DB::table('sessions')->whereNotNull('user_id')->count() }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ __('Guests') }}:</span>
                    <span class="font-semibold">{{ \Illuminate\Support\Facades\DB::table('sessions')->whereNull('user_id')->count() }}</span>
                </div>
            </div>
            <a href="{{ route('admin.sessions') }}">
                <x-ui.button variant="outline" size="sm" class="w-full">
                    <x-lucide-eye class="w-4 h-4 mr-1" />
                    {{ __('Go to sessions') }}
                </x-ui.button>
            </a>
        </x-ui.card>

    </div>

    <!-- Онлайн пользователи -->
    <div class="mb-8">         

        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-green-100 rounded-lg">
                    <x-lucide-users class="w-5 h-5 text-green-600" />
                </div>
                <h2 class="text-lg font-semibold text-gray-800">{{ __('Online users') }}</h2>
                <span class="inline-block px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                    {{ \App\Models\User::getOnlineUsers()->count() }} {{ __('online') }}
                </span>
            </div>

            <div class="flex flex-wrap gap-3">
                @forelse(\App\Models\User::getOnlineUsers() as $onlineUser)
                    <a href="{{ route('admin.users.show', $onlineUser) }}" class="flex items-center gap-2 px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition">   
                        <div class="relative">
                            <x-avatar src="{{ $onlineUser->avatar }}" name="{{ $onlineUser->name }}" size="sm" />
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-white"></span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $onlineUser->name }}</p>
                            <p class="text-xs text-gray-500">{{ $onlineUser->role === 'admin' ? __('Admin') : __('User') }}</p>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-gray-500 py-4 w-full">
                        <x-lucide-users class="w-8 h-8 mx-auto text-gray-300 mb-2" />
                        <p class="text-sm">{{ __('No users online') }}</p>
                    </div>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <!-- Дополнительная статистика -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Статистика сайта -->
        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-green-100 rounded-lg">
                    <x-lucide-bar-chart-3 class="w-5 h-5 text-green-600" />
                </div>
                <h2 class="text-lg font-semibold text-gray-800">{{ __('Site Statistics') }}</h2>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">{{ __('Registered today') }}</span>
                    <span class="font-semibold">{{ \App\Models\User::whereDate('created_at', today())->count() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">{{ __('Last 7 days') }}</span>
                    <span class="font-semibold">{{ \App\Models\User::where('created_at', '>=', now()->subDays(7))->count() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">{{ __('Last 30 days') }}</span>
                    <span class="font-semibold">{{ \App\Models\User::where('created_at', '>=', now()->subDays(30))->count() }}</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                    <span class="text-gray-600">{{ __('Total users') }}</span>
                    <span class="font-semibold text-lg">{{ \App\Models\User::count() }}</span>
                </div>
            </div>
        </x-ui.card>

        <!-- Последние зарегистрированные пользователи -->
        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <x-lucide-clock class="w-5 h-5 text-yellow-600" />
                </div>
                <h2 class="text-lg font-semibold text-gray-800">{{ __('Latest users') }}</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                <div class="py-3 flex items-center justify-between">
                    <a href="{{ route('admin.users.show', $user) }}" >
                        <div class="flex items-center gap-3">
                            <x-avatar src="{{ $user->avatar }}" name="{{ $user->name }}" size="sm" />
                            <div>
                                <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </a>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                        <span class="inline-block px-2 py-0.5 rounded text-xs {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $user->role === 'admin' ? __('Admin') : __('User') }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</div>
@endsection
