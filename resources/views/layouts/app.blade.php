<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('My Site'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-gray-100">

   <!-- Шапка сайта (навигация) -->
    <nav class="bg-white sticky top-0 shadow-lg z-10">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">            
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}"
                class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent hover:opacity-80 transition">
                    {{ __('Logo') }}
                </a>               
            
            <div class="flex items-center space-x-4">
                
                  <!-- Переключатель языка -->
                <x-language-switcher />    
                @auth
                    <!-- Выпадающее меню профиля -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-3 hover:bg-gray-50 rounded-lg px-3 py-2 transition">
                            <x-avatar src="{{ auth()->user()->avatar }}" name="{{ auth()->user()->name }}" size="sm" />
                            <div class="text-left hidden md:block">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">
                                    @if(auth()->user()->isAdmin())
                                        {{ __('Administrator') }}
                                    @else
                                        {{ __('User') }}
                                    @endif
                                </p>
                            </div>
                            <x-lucide-chevron-down class="w-4 h-4 text-gray-400 hidden md:block" />
                        </button>

                        <!-- Выпадающее меню -->
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-lg shadow-xl z-50 py-2"
                            x-cloak>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 transition">
                                <x-lucide-user class="w-4 h-4 text-gray-500" />
                                <span class="text-sm">{{ __('Profile') }}</span>
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 transition">
                                    <x-lucide-shield class="w-4 h-4 text-gray-500" />
                                    <span class="text-sm">{{ __('Admin Panel') }}</span>
                                </a>
                            @endif

                            <hr class="my-2 border-gray-100">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 transition w-full text-left">
                                    <x-lucide-log-out class="w-4 h-4 text-red-500" />
                                    <span class="text-sm text-red-600">{{ __('Logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>                   

                    <!-- Уведомления -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-1 rounded-full hover:bg-gray-100 transition">
                            <x-lucide-bell class="w-6 h-6 text-gray-600" />
                            @if(auth()->user()->unreadNotifications()->count())
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                    {{ auth()->user()->unreadNotifications()->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 p-4 w-80 bg-white border border-slate-200 rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto"
                             x-cloak>
                            <div class="p-3 border-b border-slate-200 flex justify-between items-center">
                                <h3 class="font-semibold">{{ __('Notifications') }}</h3>
                                <a href="{{ route('notifications.index') }}" class="text-xs text-blue-500 hover:underline">
                                    {{ __('All notifications') }}
                                </a>
                            </div>
                            <div class="divide-y divide-slate-200">
                                @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
                                <a href="{{ route('notifications.index') }}"
                                   class="block p-3 hover:bg-gray-50 transition {{ $notification->is_read ? '' : 'bg-blue-50' }}">
                                    <div class="flex items-start gap-2">
                                        <div class="mt-1">
                                            @if($notification->type === 'success')
                                                <x-lucide-check-circle class="w-5 h-5 text-green-500" />
                                            @elseif($notification->type === 'warning')
                                                <x-lucide-alert-triangle class="w-5 h-5 text-yellow-500" />
                                            @elseif($notification->type === 'danger')
                                                <x-lucide-x-circle class="w-5 h-5 text-red-500" />
                                            @else
                                                <x-lucide-info class="w-5 h-5 text-blue-500" />
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-800">{{ $notification->title }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                    <div class="p-6 text-center text-gray-500 text-sm">
                                        <x-lucide-inbox class="w-8 h-8 mx-auto text-gray-300 mb-2" />
                                        {{ __('No notifications') }}
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                @else
                    <x-ui.button variant="ghost" size="sm" as="a" href="{{ route('login') }}">
                        <x-lucide-log-in class="w-4 h-4 mr-1" />
                        {{ __('Login') }}
                    </x-ui.button>
                    <x-ui.button variant="default" size="sm" as="a" href="{{ route('register.create') }}">
                        <x-lucide-user-plus class="w-4 h-4 mr-1" />
                        {{ __('Register') }}
                    </x-ui.button>
                @endauth
                      
            </div>
        </div>
    </nav>

   <!-- Toast уведомления (не двигают страницу) -->
    <div x-data="toast()" x-init="init()" class="fixed bottom-8 right-8 z-50 space-y-2">
        <template x-for="(toast, index) in toasts" :key="index">
            <div x-show="visible[index]"
                x-transition.duration.300ms
                class="flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg text-white min-w-[18.75rem] max-w-md"
                :class="{
                    'bg-green-500': toast.type === 'success',
                    'bg-red-500': toast.type === 'error',
                    'bg-blue-500': toast.type === 'info'
                }">
                <div x-html="toast.icon" class="w-5 h-5 shrink-0"></div>
                <p class="flex-1 text-sm" x-text="toast.message"></p>
                <button @click="removeToast(index)" class="text-white/80 hover:text-white transition">
                    <x-lucide-x class="w-4 h-4" />
                </button>
            </div>
        </template>
    </div>

    <!-- Основное содержимое страницы -->
    <main class="py-8">
        @yield('content')
    </main>

    @stack('scripts')

    <script>
        function toast() {
            return {
                toasts: [],
                visible: [],
                lastToast: null,

                init() {
                    window.toastFunction = this.addToast.bind(this);

                    @if(session('success'))
                        this.addToast('{{ session('success') }}', 'success');
                    @endif

                    @if(session('error'))
                        this.addToast('{{ session('error') }}', 'error');
                    @endif

                    @if($errors->any())
                        @foreach($errors->all() as $error)
                            this.addToast('{{ $error }}', 'error');
                        @endforeach
                    @endif
                },

                addToast(message, type = 'success') {
                    // Защита от дублей (одинаковое сообщение в течение 2 секунд)
                    const now = Date.now();
                    if (this.lastToast &&
                        this.lastToast.message === message &&
                        this.lastToast.type === type &&
                        (now - this.lastToast.time) < 2000) {
                        return;
                    }

                    this.lastToast = { message, type, time: now };

                    const icons = {
                        success: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                        error: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
                        info: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
                    };

                    this.toasts.push({ message, type, icon: icons[type] });
                    this.visible.push(true);

                    const index = this.toasts.length - 1;

                    setTimeout(() => {
                        this.removeToast(index);
                    }, 4000);
                },

                removeToast(index) {
                    this.visible[index] = false;
                    setTimeout(() => {
                        this.toasts.splice(index, 1);
                        this.visible.splice(index, 1);
                    }, 300);
                }
            }
        }
    </script>
</body>
</html>