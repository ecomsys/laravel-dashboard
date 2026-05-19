@extends('layouts.app')

@section('title', __('Session Management'))

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('Session Management') }}</h1>
        <p class="text-gray-500 mt-1">{{ __('View and manage active user sessions') }}</p>
    </div>

    <x-ui.card>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center gap-2">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <x-lucide-monitor class="w-5 h-5 text-blue-600" />
                </div>
                <h2 class="text-xl font-semibold text-gray-800">{{ __('Active sessions') }}</h2>
                <span class="inline-block px-2 py-1 bg-gray-100 rounded-full text-xs text-gray-600">
                    {{ __('Total') }}: {{ $sessions->total() }}
                </span>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('admin.sessions.destroy-all') }}"
                      onsubmit="return confirm('{{ __('Terminate all sessions except yours?') }}')">
                    @csrf
                    @method('DELETE')
                    <x-ui.button variant="outline" size="sm" type="submit">
                        <x-lucide-log-out class="w-4 h-4 mr-1" />
                        {{ __('Terminate all (except mine)') }}
                    </x-ui.button>
                </form>
                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                    <x-lucide-arrow-left class="w-4 h-4" />
                    {{ __('Back to admin') }}
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('User') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('IP address') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('User Agent') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Last activity') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($sessions as $session)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">
                            @if($session->user_id)
                                <a href="{{ route('admin.users.show', $session->user_id) }}" class="flex items-center gap-3 hover:bg-gray-50 rounded-lg p-2 -m-2 transition">
                                    <x-avatar src="{{ $session->user_avatar }}" name="{{ $session->user_name ?? __('Guest') }}" size="sm" />
                                    <div>
                                        <p class="font-medium text-gray-800 hover:text-blue-600">{{ $session->user_name ?? __('Guest') }}</p>
                                        <p class="text-xs text-gray-500">{{ $session->user_email ?? __('Not authenticated') }}</p>
                                    </div>
                                </a>
                            @else
                                <div class="flex items-center gap-3">
                                    <x-avatar src="{{ $session->user_avatar }}" name="{{ $session->user_name ?? __('Guest') }}" size="sm" />
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $session->user_name ?? __('Guest') }}</p>
                                        <p class="text-xs text-gray-500">{{ $session->user_email ?? __('Not authenticated') }}</p>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 font-mono">
                            {{ $session->ip_address ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 max-w-xs truncate">
                            {{ $session->user_agent ? Str::limit($session->user_agent, 50) : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">
                            {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                            <span class="text-xs text-gray-400 block">
                                {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->format('d.m.Y H:i') }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($session->id === $currentSessionId)
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                    <x-lucide-circle class="w-2 h-2 fill-green-500" />
                                    {{ __('Current') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs">
                                    <x-lucide-circle class="w-2 h-2" />
                                    {{ __('Active') }}
                                </span>
                            @endif
                        </tr>
                        <td class="px-4 py-3">
                            @if($session->id !== $currentSessionId)
                                <form method="POST" action="{{ route('admin.sessions.destroy', $session->id) }}"
                                    onsubmit="return confirm('{{ __('Terminate this session? The user will be logged out.') }}')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition flex items-center gap-1">
                                        <x-lucide-log-out class="w-4 h-4" />
                                        <span class="text-sm">{{ __('Terminate') }}</span>
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1 text-gray-400 text-sm">
                                    <x-lucide-check class="w-4 h-4" />
                                    {{ __('Your session') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-200">
            {{ $sessions->links() }}
        </div>
    </x-ui.card>
</div>
@endsection