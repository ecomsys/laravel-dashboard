<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Logo') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">

    <!-- Шапка -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}"
                class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent hover:opacity-80 transition">
                    {{ __('Logo') }}
                </a>

            <div class="flex items-center gap-3">
                 <!-- Переключатель языка -->
                <x-language-switcher />
                @auth
                    <x-ui.button variant="ghost" size="sm" as="a" href="{{ route('dashboard') }}">
                        <x-lucide-layout-dashboard class="w-4 h-4 mr-1" />
                        {{ __('Dashboard') }}
                    </x-ui.button>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <x-ui.button variant="outline" size="sm" type="submit">
                            <x-lucide-log-out class="w-4 h-4 mr-1" />
                            {{ __('Logout') }}
                        </x-ui.button>
                    </form>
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

    <!-- Hero секция -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-purple-50 -z-10"></div>

        <div class="container mx-auto px-6 py-20 md:py-32">
            <div class="text-center max-w-4xl mx-auto">
                <div class="mb-6">
                    <h1 class="text-5xl md:text-7xl font-bold text-gray-900 mb-6">
                        {{ __('Create and') }}<br>
                        <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            {{ __('manage projects') }}
                        </span>
                    </h1>
                </div>

                <p class="text-xl text-gray-600 mb-12 max-w-2xl mx-auto leading-relaxed">
                    {{ __('A modern platform for your tasks. Simplicity, reliability and convenience in one place.') }}
                </p>

                @guest
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <x-ui.button variant="default" size="lg" as="a" href="{{ route('register.create') }}" class="group">
                            <x-lucide-rocket class="w-5 h-5 mr-2 group-hover:translate-x-1 transition-transform" />
                            {{ __('Get started for free') }}
                        </x-ui.button>
                        <x-ui.button variant="outline" size="lg" as="a" href="{{ route('login') }}">
                            <x-lucide-log-in class="w-5 h-5 mr-2" />
                            {{ __('Sign in') }}
                        </x-ui.button>
                    </div>
                @else
                    <x-ui.button variant="default" size="lg" as="a" href="{{ route('dashboard') }}">
                        <x-lucide-layout-dashboard class="w-5 h-5 mr-2" />
                        {{ __('Go to dashboard') }}
                    </x-ui.button>
                @endguest
            </div>
        </div>

        <!-- Декоративные волны -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg class="w-full h-16 text-white" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="currentColor"></path>
            </svg>
        </div>
    </section>

    <!-- Секция с преимуществами -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <span class="text-sm font-semibold text-blue-600 uppercase tracking-wide">{{ __('Advantages') }}</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">
                    {{ __('Why choose us?') }}
                </h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    {{ __('A simple, secure and convenient service for all your tasks') }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="group text-center p-6 rounded-2xl hover:bg-gray-50 transition-all duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <x-lucide-shield class="w-8 h-8 text-blue-600" />
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ __('Security') }}</h3>
                    <p class="text-gray-500">{{ __('Your data is under reliable protection') }}</p>
                </div>

                <div class="group text-center p-6 rounded-2xl hover:bg-gray-50 transition-all duration-300">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <x-lucide-zap class="w-8 h-8 text-purple-600" />
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ __('Speed') }}</h3>
                    <p class="text-gray-500">{{ __('Instant response and fast operation') }}</p>
                </div>

                <div class="group text-center p-6 rounded-2xl hover:bg-gray-50 transition-all duration-300">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <x-lucide-smartphone class="w-8 h-8 text-green-600" />
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ __('Convenience') }}</h3>
                    <p class="text-gray-500">{{ __('Intuitive interface') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA секция -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                {{ __('Ready to get started?') }}
            </h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                {{ __('Join thousands of users who are already using our platform') }}
            </p>
            @guest
                <x-ui.button variant="default" size="lg" as="a" href="{{ route('register.create') }}" class="bg-white text-blue-600 hover:bg-gray-100">
                    <x-lucide-rocket class="w-5 h-5 mr-2" />
                    {{ __('Create an account') }}
                </x-ui.button>
            @else
                <x-ui.button variant="default" size="lg" as="a" href="{{ route('dashboard') }}" class="bg-white text-blue-600 hover:bg-gray-100">
                    <x-lucide-layout-dashboard class="w-5 h-5 mr-2" />
                    {{ __('Go to dashboard') }}
                </x-ui.button>
            @endguest
        </div>
    </section>

    <!-- Футер -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="container mx-auto px-6">
            <div class="text-center">
                <p class="mb-4">© {{ date('Y') }} {{ __('My Site') }}. {{ __('All rights reserved.') }}</p>
                <div class="flex justify-center gap-6">
                    <a href="#" class="hover:text-white transition">{{ __('About') }}</a>
                    <a href="#" class="hover:text-white transition">{{ __('Contacts') }}</a>
                    <a href="#" class="hover:text-white transition">{{ __('Privacy Policy') }}</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
