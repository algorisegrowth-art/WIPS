<x-app-layout>
    <x-slot name="title">Manajemen Stok Pupuk - Sumber Tani 2</x-slot>
    <x-slot name="header">Manajemen Stok Pupuk</x-slot>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-5 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Search & Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6">
        <form id="search-form" method="GET" action="{{ route('inventaris.index') }}" class="flex-1">
            <div class="flex items-center border border-gray-300 rounded-lg px-3 py-2 bg-white focus-within:ring-2 focus-within:ring-green-400 focus-within:border-green-400 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 mr-2 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="text"
                    name="search"
                    id="search-input"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pupuk..."
                    autocomplete="off"
                    class="w-full text-sm text-gray-700 placeholder-gray-400 bg-transparent outline-none border-none focus:ring-0"
                />
                <button type="submit" class="sr-only">Cari</button>
                @if(request('search'))
                    <a href="{{ route('inventaris.index') }}" class="text-gray-300 hover:text-gray-500 ml-1 flex-shrink-0" title="Hapus pencarian">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('inventaris.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Pupuk Baru
        </a>
    </div>

    @if(request('search'))
        <p class="text-sm text-gray-500 mb-4">
            Hasil pencarian: <span class="font-semibold text-gray-700">"{{ request('search') }}"</span>
            — {{ $inventory->count() }} produk ditemukan
        </p>
    @endif

    {{-- Mobile Card View (hidden on md+) --}}
    <div class="md:hidden space-y-3 mb-4">
        @forelse ($inventory as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-start justify-between gap-2 mb-2">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">{{ $item->product_name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Batas Aman: {{ $item->safe_limit }} {{ $item->unit }}</p>
                </div>
                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full flex-shrink-0
                    {{ $item->category === 'Subsidi' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                    {{ $item->category }}
                </span>
            </div>
            <div class="flex items-center justify-between text-sm mb-3">
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Harga</p>
                    <p class="text-gray-700 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}<span class="text-gray-400 text-xs"> / Karung</span></p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400 mb-0.5">Stok</p>
                    <p class="font-bold text-lg {{ $item->getMenipis() ? 'text-red-500' : 'text-green-600' }}">
                        {{ $item->stock }} <span class="text-gray-500 text-xs font-normal">{{ $item->unit }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                <button onclick="openModal('modal-masuk-{{ $item->id }}')"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 rounded-lg border border-green-300 bg-green-50 hover:bg-green-100 text-green-600 text-xs font-medium transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Masuk
                </button>
                <button onclick="openModal('modal-keluar-{{ $item->id }}')"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 rounded-lg border border-red-300 bg-red-50 hover:bg-red-100 text-red-500 text-xs font-medium transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Keluar
                </button>
                <a href="{{ route('inventaris.edit', $item->id) }}"
                   class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-100 text-gray-500 transition" title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
                <button onclick="openModal('modal-hapus-{{ $item->id }}')"
                        class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-gray-200 hover:bg-red-50 hover:border-red-200 text-gray-400 hover:text-red-500 transition" title="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 py-16 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-3 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <p class="text-gray-400 text-sm">
                @if(request('search')) Tidak ada pupuk dengan nama <strong>"{{ request('search') }}"</strong>.
                @else Tidak ada data pupuk ditemukan. @endif
            </p>
        </div>
        @endforelse
    </div>

    {{-- Desktop Table (hidden below md) --}}
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-6 py-4 text-gray-600 font-semibold">Nama Produk</th>
                    <th class="text-left px-4 py-4 text-gray-600 font-semibold">Kategori</th>
                    <th class="text-left px-4 py-4 text-gray-600 font-semibold">Harga (HET/Jual)</th>
                    <th class="text-left px-4 py-4 text-gray-600 font-semibold">Stok Saat Ini</th>
                    <th class="text-center px-4 py-4 text-gray-600 font-semibold">Transaksi</th>
                    <th class="text-center px-4 py-4 text-gray-600 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($inventory as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-gray-800">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Batas Aman: {{ $item->safe_limit }} {{ $item->unit }}</p>
                    </td>
                    <td class="px-4 py-4">
                        <span class="inline-block text-xs font-medium px-3 py-1 rounded-full
                            {{ $item->category === 'Subsidi' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $item->category }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-gray-700">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                        <span class="text-gray-400">/ Karung</span>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-bold text-lg {{ $item->getMenipis() ? 'text-red-500' : 'text-green-600' }}">
                            {{ $item->stock }}
                        </span>
                        <span class="text-gray-500 text-xs ml-1">{{ $item->unit }}</span>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openModal('modal-masuk-{{ $item->id }}')"
                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-green-300 bg-green-50 hover:bg-green-100 text-green-600 transition"
                                    title="Stok Masuk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                            </button>
                            <button onclick="openModal('modal-keluar-{{ $item->id }}')"
                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-red-300 bg-red-50 hover:bg-red-100 text-red-500 transition"
                                    title="Stok Keluar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('inventaris.edit', $item->id) }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-gray-200 hover:bg-gray-100 text-gray-500 transition"
                                title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </a>
                            <button onclick="openModal('modal-hapus-{{ $item->id }}')"
                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-gray-200 hover:bg-red-50 hover:border-red-200 text-gray-400 hover:text-red-500 transition"
                                    title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                    <path d="M10 11v6"/><path d="M14 11v6"/>
                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>

                {{-- Modal Stok Masuk --}}
                <div id="modal-masuk-{{ $item->id }}"
                     class="modal-backdrop"
                     style="display:none; position:fixed; inset:0; z-index:50; align-items:center; justify-content:center; background-color:rgba(0,0,0,0.5);">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6" onclick="event.stopPropagation()">
                        <h3 class="text-base font-bold text-gray-800 mb-1">Stok Masuk</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $item->product_name }}</p>
                        <form method="POST" action="{{ route('inventaris.stock-in', $item->id) }}">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Masuk</label>
                            <input type="number" name="stock" min="1" placeholder="Contoh: 10"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 mb-4" required />
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-2.5 rounded-lg transition">
                                    Simpan
                                </button>
                                <button type="button" onclick="closeModal('modal-masuk-{{ $item->id }}')"
                                        class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-lg hover:bg-gray-50 transition">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Modal Stok Keluar --}}
                <div id="modal-keluar-{{ $item->id }}"
                     class="modal-backdrop"
                     style="display:none; position:fixed; inset:0; z-index:50; align-items:center; justify-content:center; background-color:rgba(0,0,0,0.5);">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 p-6" onclick="event.stopPropagation()">
                        <h3 class="text-base font-bold text-gray-800 mb-1">Stok Keluar</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $item->product_name }} — Stok: <strong>{{ $item->stock }} {{ $item->unit }}</strong></p>
                        <form method="POST" action="{{ route('inventaris.stock-out', $item->id) }}">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Keluar</label>
                            <input type="number" name="stock" min="1" max="{{ $item->stock }}" placeholder="Contoh: 5"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 mb-4" required />
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-lg transition">
                                    Simpan
                                </button>
                                <button type="button" onclick="closeModal('modal-keluar-{{ $item->id }}')"
                                        class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-lg hover:bg-gray-50 transition">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Modal Hapus --}}
                <div id="modal-hapus-{{ $item->id }}"
                     class="modal-backdrop"
                     style="display:none; position:fixed; inset:0; z-index:50; align-items:center; justify-content:center; background-color:rgba(0,0,0,0.6);">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6 border border-gray-100" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-red-100 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-500" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                <path d="M10 11v6"/><path d="M14 11v6"/>
                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-800 text-center mb-2">Hapus Pupuk</h3>
                        <p class="text-sm text-gray-500 text-center mb-6">
                            Apakah kamu yakin ingin menghapus<br>
                            <strong class="text-gray-700">{{ $item->product_name }}</strong>?<br>
                            <span class="text-red-400 text-xs">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                        <div class="flex gap-2">
                            <button type="button" onclick="closeModal('modal-hapus-{{ $item->id }}')"
                                    class="flex-1 border border-gray-200 text-gray-600 text-sm font-medium py-2.5 rounded-lg hover:bg-gray-50 transition">
                                Batal
                            </button>
                            <form method="POST" action="{{ route('inventaris.destroy', $item->id) }}" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-lg transition">
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-400 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-3 text-gray-300" viewBox="0 0 24 24" fill="none"
                              stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        </svg>
                        @if(request('search'))
                            Tidak ada pupuk dengan nama <strong>"{{ request('search') }}"</strong>.
                        @else
                            Tidak ada data pupuk ditemukan.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <script>
        function openModal(id) {
            const el = document.getElementById(id);
            el.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            el.style.display = 'none';
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.addEventListener('click', function () {
                closeModal(this.id);
            });
        });

        // Tutup dengan Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-backdrop').forEach(el => {
                    if (el.style.display === 'flex') closeModal(el.id);
                });
            }
        });

        // Search debounce
        const searchInput = document.getElementById('search-input');
        const searchForm  = document.getElementById('search-form');
        let searchTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => searchForm.submit(), 400);
        });
    </script>

</x-app-layout>