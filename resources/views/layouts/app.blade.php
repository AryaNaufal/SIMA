<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans antialiased">
<div x-data="{ sidebarOpen: false, sidebarCollapsed: false }" class="bg-gray-100">
    <!-- Off-canvas menu for mobile, show/hide based on off-canvas menu state. -->
    <div x-show="sidebarOpen" class="fixed inset-0 flex z-40 sm:hidden"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
    >
        <div @click="sidebarOpen = false" class="fixed inset-0">
            <div class="absolute inset-0 bg-gray-600 opacity-75"></div>
        </div>
        <aside class="relative flex-1 flex flex-col max-w-xs w-full bg-gray-900 text-white p-4">
            @include('layouts.sidebar')
        </aside>
    </div>

    <!-- Static sidebar for desktop -->
    <aside :class="{ 'w-64': !sidebarCollapsed, 'w-20': sidebarCollapsed }" class="hidden sm:flex sm:flex-shrink-0 bg-gray-900 text-white p-4 transition-all duration-300 flex-col fixed h-screen overflow-y-auto">
        @include('layouts.sidebar')
    </aside>

    <div class="flex-1 flex flex-col" :class="{ 'sm:ml-64': !sidebarCollapsed, 'sm:ml-20': sidebarCollapsed }">
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <button @click.stop="sidebarCollapsed = !sidebarCollapsed" class="hidden sm:block text-gray-500 hover:text-gray-700">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <div>{{ $header }}</div>
                        <button @click.stop="sidebarOpen = !sidebarOpen" class="sm:hidden -mr-2 flex items-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </header>
        @endisset

        <main class="flex-1 overflow-y-auto min-h-screen">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
