{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Sumber Tani 2') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-sumbertani.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Sidebar --}}
    <x-sidebar />

    {{-- Main area: offset on desktop, full-width on mobile --}}
    <div class="lg:ml-72 flex flex-col min-h-screen">

        {{-- Top Bar --}}
        <header x-data="{}" class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-3">

            {{-- Left: Hamburger (mobile) + Page Title --}}
            <div class="flex items-center gap-3 min-w-0">
                {{-- Hamburger button — mobile only --}}
                <button id="sidebar-toggle"
                        @click="$dispatch('sidebar-open')"
                        class="lg:hidden flex-shrink-0 w-9 h-9 inline-flex items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 transition"
                        aria-label="Buka sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>

                <h1 class="text-lg sm:text-xl font-bold text-gray-800 truncate">
                    {{ $header ?? 'Dashboard' }}
                </h1>
            </div>

            {{-- Right: Kios badge + Profile --}}
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                {{-- Kios badge — hidden on very small screens --}}
                <span class="hidden sm:inline-block text-xs sm:text-sm text-green-700 border border-green-300 bg-green-50 rounded-full px-3 sm:px-4 py-1 font-medium whitespace-nowrap">
                    Kios Pupuk Lengkap (KPL)
                </span>

                {{-- Profile dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            id="profile-btn"
                            class="w-9 h-9 rounded-full bg-green-700 flex items-center justify-center text-white font-bold text-sm hover:bg-green-800 transition focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2">
                        {{ strtoupper(substr(auth()->user()->name ?? 'ST', 0, 2)) }}
                    </button>

                    {{-- Dropdown Panel --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50"
                         style="display: none;">

                        {{-- User info --}}
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</p>
                        </div>

                        {{-- Menu items --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            Edit Profil
                        </a>

                        <div class="border-t border-gray-100 mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-3 px-4 py-2.5 w-full text-left text-sm text-red-600 hover:bg-red-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-400" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                    Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            {{ $slot }}
        </main>

    </div>

</body>
</html>