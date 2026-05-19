@extends('layouts.app')

@section('title', __('Forgot Password'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-key class="w-6 h-6 text-yellow-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('Forgot your password?') }}</h1>
            <p class="text-gray-500 text-sm mt-1">
                {{ __('Enter your email and we will send you a password reset link') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <x-ui.input type="email" name="email" label="{{ __('Email address') }}" placeholder="your@email.com" value="{{ old('email') }}" required>
                <x-slot name="icon">
                    <x-lucide-mail class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <div class="mt-6">
                <x-ui.button variant="default" size="md" type="submit" class="w-full">
                    <x-lucide-send class="w-4 h-4 mr-2" />
                    {{ __('Send reset link') }}
                </x-ui.button>
            </div>
        </form>

        @if(session('success'))
            <div class="mt-4 text-center">
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email') }}">
                    <button type="submit" class="text-sm text-blue-600 hover:text-blue-700 hover:underline">
                        {{ __('Didn\'t receive the email? Resend') }}
                    </button>
                </form>
            </div>
        @endif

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