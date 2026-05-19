@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
<div class="container mx-auto px-6 max-w-4xl">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <x-lucide-bell class="w-6 h-6" />
                {{ __('Notifications') }}
            </h1>
            <div class="flex items-center gap-3">
                @if(auth()->user()->unreadNotifications()->count())
                    <form method="POST" action="{{ route('notifications.read-all') }}" class="inline">
                        @csrf
                        @method('PUT')
                        <x-ui.button variant="ghost" size="sm" type="submit">
                            <x-lucide-check-check class="w-4 h-4 mr-1" />
                            {{ __('Mark all as read') }}
                        </x-ui.button>
                    </form>
                @endif
                <x-ui.button variant="ghost" size="sm" href="{{ route('dashboard') }}">
                    <x-lucide-arrow-left class="w-4 h-4 mr-1" />
                    {{ __('Back') }}
                </x-ui.button>
            </div>
        </div>

        <div class="divide-y divide-slate-200">
            @forelse($notifications as $notification)
            <div class="py-4 {{ $notification->is_read ? '' : 'bg-blue-50 -mx-6 px-6 rounded-lg' }}">
                <div class="flex items-start gap-3">
                    <!-- Иконка типа уведомления -->
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                        {{ $notification->type === 'success' ? 'bg-green-100 text-green-600' : 
                           ($notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600' : 
                           ($notification->type === 'danger' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600')) }}">
                        @if($notification->type === 'success')
                            <x-lucide-check-circle class="w-5 h-5" />
                        @elseif($notification->type === 'warning')
                            <x-lucide-alert-triangle class="w-5 h-5" />
                        @elseif($notification->type === 'danger')
                            <x-lucide-x-circle class="w-5 h-5" />
                        @else
                            <x-lucide-info class="w-5 h-5" />
                        @endif
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex flex-wrap justify-between items-start gap-2">
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $notification->title }}</h3>
                                <p class="text-gray-600 text-sm mt-1">{{ $notification->message }}</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-xs text-gray-400">{{ $notification->created_at->format('d.m.Y H:i') }}</span>
                                
                                @if(!$notification->is_read)
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-blue-500 hover:text-blue-700 transition" title="{{ __('Mark as read') }}">
                                            <x-lucide-check class="w-4 h-4" />
                                        </button>
                                    </form>
                                @endif
                                
                                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" 
                                      class="inline" 
                                      onsubmit="return confirm('{{ __('Are you sure ?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition" title="{{ __('Delete') }}">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <div class="py-12 text-center text-gray-500">
                    <x-lucide-inbox class="w-12 h-12 mx-auto text-gray-300 mb-3" />
                    <p class="text-lg">{{ __('No notifications') }}</p>
                    <p class="text-sm mt-1">{{ __('When new notifications appear, they will be displayed here') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
@endsection