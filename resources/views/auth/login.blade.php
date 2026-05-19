@extends('layouts.app')

@section('title', __('Login'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-log-in class="w-6 h-6 text-blue-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('Welcome') }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ __('Log in to your account') }}</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <x-ui.input type="email" name="email" label="{{ __('Email address') }}" placeholder="your@email.com" required>
                <x-slot name="icon">
                    <x-lucide-mail class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <x-ui.input type="password" name="password" label="{{ __('Password') }}" placeholder="••••••••" required>
                <x-slot name="icon">
                    <x-lucide-key class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <div class="mb-6 flex items-center justify-between">
                <x-ui.checkbox name="remember" label="{{ __('Remember me') }}" />
                
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 hover:underline">
                    {{ __('Forgot your password?') }}
                </a>
            </div>

            <x-ui.button variant="default" size="md" type="submit" class="w-full">
                <x-lucide-log-in class="w-4 h-4 mr-2" />
                {{ __('Login') }}
            </x-ui.button>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600">
                {{ __('Don\'t have an account?') }}
                <a href="{{ route('register.create') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    {{ __('Register') }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection