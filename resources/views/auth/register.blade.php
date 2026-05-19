@extends('layouts.app')

@section('title', __('Register'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-[37.5rem]">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-user-plus class="w-6 h-6 text-green-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('Create an account') }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ __('Register to get access') }}</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                {{-- Левая колонка: Имя и Email --}}
                <div class="space-y-4">
                    <x-ui.input type="text" name="name" label="{{ __('Name') }}" placeholder="{{ __('Your name') }}" required>
                        <x-slot name="icon">
                            <x-lucide-user class="w-4 h-4 text-gray-400" />
                        </x-slot>
                    </x-ui.input>

                    <x-ui.input type="email" name="email" label="{{ __('Email address') }}" placeholder="your@email.com" required>
                        <x-slot name="icon">
                            <x-lucide-mail class="w-4 h-4 text-gray-400" />
                        </x-slot>
                    </x-ui.input>
                </div>

                {{-- Правая колонка: Пароль и Подтверждение --}}
                <div class="space-y-4">
                    <x-ui.input type="password" name="password" label="{{ __('Password') }}" placeholder="{{ __('Minimum 8 characters') }}" required>
                        <x-slot name="icon">
                            <x-lucide-key class="w-4 h-4 text-gray-400" />
                        </x-slot>
                    </x-ui.input>

                    <x-ui.input type="password" name="password_confirmation" label="{{ __('Confirm password') }}" placeholder="{{ __('Repeat password') }}" required>
                        <x-slot name="icon">
                            <x-lucide-key class="w-4 h-4 text-gray-400" />
                        </x-slot>
                    </x-ui.input>
                </div>
            </div>

            <div class="mt-8">
                <x-ui.button variant="default" size="md" type="submit" class="w-full">
                    <x-lucide-user-plus class="w-4 h-4 mr-2" />
                    {{ __('Register') }}
                </x-ui.button>
            </div>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    {{ __('Login') }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection