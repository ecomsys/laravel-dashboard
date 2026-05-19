@extends('layouts.app')

@section('title', __('User Management'))

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('User Management') }}</h1>
        <p class="text-gray-500 mt-1">{{ __('View, edit and manage site users') }}</p>
    </div>

    <x-ui.card>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center gap-2">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <x-lucide-users class="w-5 h-5 text-blue-600" />
                </div>
                <h2 class="text-xl font-semibold text-gray-800">{{ __('All users') }}</h2>
                <span class="inline-block px-2 py-1 bg-gray-100 rounded-full text-xs text-gray-600">
                    {{ __('Total') }}: {{ $users->total() }}
                </span>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                <x-lucide-arrow-left class="w-4 h-4" />
                {{ __('Back to admin') }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Avatar') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Role') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Registration date') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 ">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition ">
                        <td class="px-4 py-3 text-sm text-gray-500">#{{ $user->id }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $user) }}">
                                <x-avatar src="{{ $user->avatar }}" name="{{ $user->name }}" size="sm" />
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            @if($user->isOnline())
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                    {{ __('Online') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                    {{ __('Offline') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="font-medium text-gray-800 hover:text-blue-600 hover:underline transition">
                                {{ $user->name }}
                            </a>
                        </td>                           
     
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                      <td class="px-4 py-3">
                        <div x-data="{ 
                            updating: false,
                            selectedRole: '{{ $user->role }}',
                            isSelf: {{ $user->id === auth()->id() ? 'true' : 'false' }},
                            updateRole(role, userId) {
                                if (this.isSelf) {
                                    if (window.toastFunction) {
                                        window.toastFunction('{{ __("You cannot change your own role") }}', 'error');
                                    }
                                    this.selectedRole = '{{ $user->role }}';
                                    return;
                                }
                                
                                this.updating = true;
                                fetch(`/admin/users/${userId}/role`, {
                                    method: 'PUT',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ role: role })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        this.selectedRole = role;
                                        if (window.toastFunction) {
                                            window.toastFunction('{{ __("User role updated!") }}', 'success');
                                        }
                                    } else {
                                        this.selectedRole = '{{ $user->role }}';
                                        if (window.toastFunction) {
                                            window.toastFunction(data.message || '{{ __("Error updating role") }}', 'error');
                                        }
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    this.selectedRole = '{{ $user->role }}';
                                    if (window.toastFunction) {
                                        window.toastFunction('{{ __("Error updating role") }}', 'error');
                                    }
                                })
                                .finally(() => {
                                    this.updating = false;
                                });
                            }
                        }" class="relative inline-block w-40">
                            <!-- Спинер поверх селекта -->
                            <div x-show="updating" 
                                class="absolute inset-0 bg-white/80 rounded-lg flex items-center justify-center z-10"
                                x-cloak>
                                <svg class="w-4 h-4 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            
                            <div class="relative">
                                <select 
                                    x-model="selectedRole"
                                    @change="updateRole($event.target.value, {{ $user->id }})"
                                    :disabled="updating || isSelf"
                                    class="w-full appearance-none px-3 py-1.5 pr-8 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                                    <option value="user">
                                        <x-lucide-user class="w-3.5 h-3.5 inline mr-1" />
                                        {{ __('User') }}
                                    </option>
                                    <option value="admin">
                                        <x-lucide-shield class="w-3.5 h-3.5 inline mr-1" />
                                        {{ __('Administrator') }}
                                    </option>
                                </select>
                                
                                <!-- Каретка -->
                                <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                    <x-lucide-chevron-down class="w-4 h-4 text-gray-400" />
                                </div>
                            </div>
                        </div>
                    </td>
                        <td class="px-4 py-3 text-sm text-gray-500">
                            {{ $user->created_at->format('d.m.Y') }}
                            <span class="text-xs text-gray-400 block">{{ $user->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      onsubmit="return confirm('{{ __("Are you sure you want to delete user :name? This action cannot be undone!", ["name" => $user->name]) }}')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition flex items-center gap-1">
                                        <x-lucide-trash-2 class="w-4 h-4" />
                                        <span class="text-sm">{{ __('Delete') }}</span>
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm flex items-center gap-1">
                                    <x-lucide-user-check class="w-4 h-4" />
                                    {{ __('You') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-200">
            {{ $users->links() }} 
        </div>
    </x-ui.card>
</div>
@endsection