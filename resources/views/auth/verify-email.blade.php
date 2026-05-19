@extends('layouts.app')

@section('title', __('Verify Email'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-mail-check class="w-6 h-6 text-blue-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ __('Verify Email') }}</h1>
            <p class="text-gray-500 text-sm">
                {{ __('We sent a verification link to your email address.') }}
            </p>
        </div>        

        <div class="text-center">
            <p class="text-gray-500 text-sm mb-3">
                {{ __('Didn\'t receive the email?') }}
            </p>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-ui.button variant="outline" size="sm" type="submit">
                    <x-lucide-send class="w-4 h-4 mr-2" />
                    {{ __('Resend email') }}
                </x-ui.button>
            </form>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-600 text-sm font-medium hover:underline">
                    <x-lucide-log-out class="w-4 h-4 inline mr-1" />
                    {{ __('Logout') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection