@extends('layouts.app')

@section('title', __('Delete Account'))

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <div class="text-center mb-6">
            <div class="mx-auto w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <x-lucide-alert-triangle class="w-6 h-6 text-red-600" />
            </div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('Delete Account') }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ __('This action is irreversible') }}</p>
        </div>

        <div class="flex items-start gap-2 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
            <x-lucide-alert-circle class="w-5 h-5 shrink-0 mt-0.5" />
            <div class="text-sm">
                <strong>{{ __('Warning!') }}</strong> {{ __('All your data will be permanently deleted.') }}
            </div>
        </div>

        @if($errors->any())
            <div class="flex items-start gap-2 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <x-lucide-alert-circle class="w-5 h-5 shrink-0 mt-0.5" />
                <div class="flex-1">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('{{ __('Are you sure you want to permanently delete your account? This action cannot be undone!') }}')">
            @csrf
            @method('DELETE')

            <x-ui.input type="password" name="password" label="{{ __('Confirm Password') }}" placeholder="{{ __('Enter your password') }}" required>
                <x-slot name="icon">
                    <x-lucide-lock class="w-4 h-4 text-gray-400" />
                </x-slot>
            </x-ui.input>

            <div class="flex gap-3 mt-6">
                <x-ui.button variant="destructive" size="md" type="submit" class="flex-1">
                    <x-lucide-trash-2 class="w-4 h-4 mr-2" />
                    {{ __('Delete Account') }}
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