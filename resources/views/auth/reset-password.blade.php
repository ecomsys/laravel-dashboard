@extends('layouts.app')

@section('title', __('Reset Password'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-key-round class="w-6 h-6 text-blue-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('New password') }}</h1>
            <p class="text-gray-500 text-sm mt-1">
                {{ __('Create a new password for your account') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <x-ui.input type="password" name="password" label="{{ __('New password') }}" placeholder="{{ __('Minimum 8 characters') }}" required>
                <x-slot name="icon">
                    <x-lucide-lock class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <x-ui.input type="password" name="password_confirmation" label="{{ __('Confirm password') }}" placeholder="{{ __('Repeat password') }}" required>
                <x-slot name="icon">
                    <x-lucide-lock class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <div class="mt-6">
                <x-ui.button variant="default" size="md" type="submit" class="w-full">
                    <x-lucide-check-circle class="w-4 h-4 mr-2" />
                    {{ __('Reset password') }}
                </x-ui.button>
            </div>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <p class="text-sm text-gray-600">
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                    {{ __('Back to login') }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection