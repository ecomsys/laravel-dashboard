@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('Dashboard') }}</h1>
        <p class="text-gray-500 mt-1">{{ __('Welcome to your dashboard') }}</p>
    </div>

    <!-- Приветственная карточка -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <x-ui.card class="lg:col-span-2 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <x-avatar src="{{ auth()->user()->avatar }}" name="{{ auth()->user()->name }}" size="lg" />
                    <div>
                        <h2 class="text-2xl font-bold">{{ __('Welcome back, :name!', ['name' => auth()->user()->name]) }}</h2>
                        <p class="text-blue-100 mt-1">{{ __('We are glad to see you again') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm">
                        {{ auth()->user()->isAdmin() ? __('Administrator') : __('User') }}
                    </span>
                </div>
            </div>
        </x-ui.card>

        <!-- Карточка статистики аккаунта -->
        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <x-lucide-bar-chart-3 class="w-5 h-5 text-blue-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-800">{{ __('Account Statistics') }}</h3>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ __('Email') }}</span>
                    <span class="font-medium text-gray-800">{{ auth()->user()->email }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ __('Registration date') }}</span>
                    <span class="font-medium text-gray-800">{{ auth()->user()->created_at->format('d.m.Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ __('Member since') }}</span>
                    <span class="font-medium text-gray-800">{{ auth()->user()->created_at->diffForHumans() }}</span>
                </div>
                @if(auth()->user()->last_login_at)
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">{{ __('Last login') }}</span>
                    <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse(auth()->user()->last_login_at)->diffForHumans() }}</span>
                </div>
                @endif
            </div>
        </x-ui.card>
    </div>

    <!-- Быстрые действия -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-green-100 rounded-lg">
                    <x-lucide-user class="w-5 h-5 text-green-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-800">{{ __('Profile') }}</h3>
            </div>
            <p class="text-gray-500 text-sm mb-4">
                {{ __('Manage personal data, change avatar and contact information') }}
            </p>
            <a href="{{ route('profile.edit') }}">
                <x-ui.button variant="outline" size="md" class="w-full">
                    <x-lucide-edit class="w-4 h-4 mr-2" />
                    {{ __('Edit profile') }}
                </x-ui.button>
            </a>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <x-lucide-shield class="w-5 h-5 text-yellow-600" />
                </div>
                <h3 class="text-lg font-semibold text-gray-800">{{ __('Security') }}</h3>
            </div>
            <p class="text-gray-500 text-sm mb-4">
                {{ __('Change your password to protect your account') }}
            </p>
            <a href="{{ route('profile.password') }}">
                <x-ui.button variant="outline" size="md" class="w-full">
                    <x-lucide-key class="w-4 h-4 mr-2" />
                    {{ __('Change password') }}
                </x-ui.button>
            </a>
        </x-ui.card>
    </div>

    <!-- Дополнительная информация (если нужно) -->
    <div class="mt-6">
        <x-ui.card class="bg-gray-50 border border-gray-200">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-100 rounded-full">
                    <x-lucide-info class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium">{{ __('Tip') }}:</span> {{ __('Regularly update your password and monitor the security of your account') }}
                    </p>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>
@endsection