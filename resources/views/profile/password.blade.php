@extends('layouts.app')

@section('title', __('Change Password'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-key class="w-6 h-6 text-blue-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('Change Password') }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ __('Change your login password') }}</p>
        </div>

        <form method="POST" action="{{ route('profile.password.update') }}">
            @csrf
            @method('PUT')

            <x-ui.input type="password" name="current_password" label="{{ __('Current password') }}" placeholder="{{ __('Enter your current password') }}" required>
                <x-slot name="icon">
                    <x-lucide-lock class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <x-ui.input type="password" name="password" label="{{ __('New password') }}" placeholder="{{ __('Minimum 8 characters') }}" required>
                <x-slot name="icon">
                    <x-lucide-key class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <x-ui.input type="password" name="password_confirmation" label="{{ __('Confirm password') }}" placeholder="{{ __('Repeat new password') }}" required>
                <x-slot name="icon">
                    <x-lucide-key class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <div class="flex gap-3 mt-6">
                <x-ui.button variant="default" size="md" type="submit" class="flex-1">
                    <x-lucide-save class="w-4 h-4 mr-2" />
                    {{ __('Change password') }}
                </x-ui.button>
                <x-ui.button variant="outline" size="md" as="a" href="{{ route('profile.edit') }}" class="flex-1">
                    <x-lucide-arrow-left class="w-4 h-4 mr-2" />
                    {{ __('Cancel') }}
                </x-ui.button>
            </div>
        </form>
    </div>
</div>
@endsection