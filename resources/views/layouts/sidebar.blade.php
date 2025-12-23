<div class="flex items-center justify-center mb-6"
     :class="{'justify-between': !sidebarCollapsed, 'justify-center': sidebarCollapsed}">
    <a href="{{ route('dashboard') }}" class="flex items-center">
        <x-application-logo class="block h-10 w-auto fill-current text-white" />
        <span x-show="!sidebarCollapsed" class="ml-3 text-xl font-bold">SIMA ASET</span>
    </a>
</div>

<nav class="flex-1">
   

    @if(auth()->user()->is_admin)
        <h3 x-show="!sidebarCollapsed"
            class="px-4 pt-4 pb-2 text-gray-500 text-sm uppercase font-bold">
            Admin
        </h3>

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
        class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
        {{ request()->routeIs('dashboard')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Dashboard</span>
        </a>

        {{-- Aset --}}
        <a href="{{ route('admin.assets.index') }}"
           class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
           {{ request()->routeIs('admin.assets.*')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Aset</span>
        </a>

        {{-- Kategori --}}
        <a href="{{ route('admin.asset-categories.index') }}"
           class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
           {{ request()->routeIs('admin.asset-categories.*')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 7h.01M7 3h.01M7 11h.01M16 7h.01M16 3h.01M16 11h.01M12 21a9 9 0 110-18 9 9 0 010 18z"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Kategori</span>
        </a>

        {{-- Lokasi --}}
        <a href="{{ route('admin.locations.index') }}"
           class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
           {{ request()->routeIs('admin.locations.*')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Lokasi</span>
        </a>

        {{-- Approval --}}
        <a href="{{ route('admin.loans.index') }}"
           class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
           {{ request()->routeIs('admin.loans.*')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Approval</span>
        </a>
    @else
        <h3 x-show="!sidebarCollapsed"
            class="px-4 pt-4 pb-2 text-gray-500 text-sm uppercase font-bold">
            User
        </h3>

        {{-- Peminjaman Saya --}}
        <a href="{{ route('loans.index') }}"
        class="flex items-center py-3 px-4 rounded-lg transition-all duration-300
        {{ request()->routeIs('loans.*')
                ? 'bg-indigo-600 text-white'
                : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-3 text-base">Peminjaman Saya</span>
        </a>
    @endif

    
</nav>

<div
    x-data="{ open: false }"
    class="absolute bottom-0 left-0 w-full border-t border-gray-700">

    <!-- TRIGGER -->
    <button
        @click="open = !open"
        class="flex items-center w-full px-6 py-3 text-white hover:bg-gray-700 focus:outline-none">
        
        <img class="h-8 w-8 rounded-full"
             src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}">

        <div x-show="!sidebarCollapsed" class="ml-3 text-left">
            <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
        </div>
    </button>

    <!-- DROPDOWN (DI LUAR SIDEBAR) -->
    <div
        x-show="open"
        @click.outside="open = false"
        x-transition
        class="fixed bottom-4 z-50 w-48 bg-white rounded-md shadow-lg"
        :class="sidebarCollapsed ? 'left-16' : 'left-64'">

        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
            Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                Log Out
            </button>
        </form>
    </div>
</div>


