{{-- resources/views/components/sidebar.blade.php --}}
{{-- Alpine state lives on the body (dispatched from topbar), sidebar listens via window events --}}
<div x-data="{ open: false }"
     @sidebar-open.window="open = true"
     @sidebar-close.window="open = false"
     @keydown.escape.window="open = false">

    {{-- Overlay (mobile only) --}}
    <div x-show="open"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false"
         class="fixed inset-0 z-30 bg-black/50 lg:hidden"
         style="display:none;"></div>

    {{-- Sidebar Panel --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed top-0 left-0 h-screen w-72 bg-green-800 flex flex-col z-40
                  transform transition-transform duration-300 ease-in-out
                  lg:translate-x-0"
           style="font-family: 'Segoe UI', sans-serif;">

        {{-- Brand --}}
        <div class="px-6 py-5 border-b border-green-700 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🌱</span>
                <span class="text-white font-bold text-lg tracking-wide">Sumber Tani 2</span>
            </div>
            {{-- Close button (mobile only) --}}
            <button @click="open = false"
                    class="lg:hidden text-green-300 hover:text-white p-1 rounded-lg hover:bg-green-700 transition"
                    aria-label="Tutup sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-6 overflow-y-auto">
            <p class="text-green-300 text-xs font-semibold uppercase tracking-widest mb-3 px-2">Menu Utama</p>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}"
                       @click="open = false"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('dashboard') ? 'bg-green-600 text-white shadow' : 'text-green-100 hover:bg-green-700 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('inventaris.index') }}"
                       @click="open = false"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs('inventaris.*') ? 'bg-green-600 text-white shadow' : 'text-green-100 hover:bg-green-700 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                        Inventaris & Stok
                    </a>
                </li>
            </ul>
        </nav>

        {{-- Footer: Logout + Lokasi --}}
        <div class="px-4 py-5 border-t border-green-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center gap-3 px-4 py-2 w-full text-left text-red-300 hover:text-red-200 text-sm font-medium rounded-lg hover:bg-green-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar (Logout)
                </button>
            </form>
            <div class="mt-4 px-4">
                <p class="text-green-400 text-xs">Lokasi:</p>
                <p class="text-white text-sm font-semibold">{{ auth()->user()->location ?? 'Ciruas, Kab. Serang' }}</p>
            </div>
        </div>

    </aside>
</div>