<x-app-layout>
    <x-slot name="title">Tambah Pupuk Baru - Sumber Tani 2</x-slot>
    <x-slot name="header">Tambah Pupuk Baru</x-slot>

    <div class="max-w-2xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('inventaris.index') }}" class="hover:text-green-600 transition">Manajemen Stok Pupuk</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
            <span class="text-gray-600 font-medium">Tambah Pupuk Baru</span>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">

            <h2 class="text-base font-bold text-gray-800 mb-6 pb-4 border-b border-gray-100">
                Informasi Produk
            </h2>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                    <p class="text-sm font-semibold text-red-700 mb-1">Terdapat kesalahan input:</p>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('inventaris.store') }}" class="space-y-5">
                @csrf

                {{-- Nama Produk --}}
                <div>
                    <label for="product_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="product_name" name="product_name"
                           value="{{ old('product_name') }}"
                           placeholder="Contoh: Urea (Subsidi)"
                           class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-800
                                  focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                  @error('product_name') border-red-400 @enderror transition"
                           required />
                    @error('product_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category" name="category"
                            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-800
                                   focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                   @error('category') border-red-400 @enderror transition bg-white"
                            required>
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori...</option>
                        <option value="Subsidi"     {{ old('category') === 'Subsidi'     ? 'selected' : '' }}>Subsidi</option>
                        <option value="Non-Subsidi" {{ old('category') === 'Non-Subsidi' ? 'selected' : '' }}>Non-Subsidi</option>
                    </select>
                    @error('category')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga & Satuan (2 kolom) --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400 font-medium">Rp</span>
                            <input type="number" id="price" name="price"
                                   value="{{ old('price') }}"
                                   placeholder="112500"
                                   min="0"
                                   class="w-full border border-gray-300 rounded-lg pl-9 pr-3.5 py-2.5 text-sm text-gray-800
                                          focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                          @error('price') border-red-400 @enderror transition"
                                   required />
                        </div>
                        @error('price')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Satuan <span class="text-red-500">*</span>
                        </label>
                        <select id="unit" name="unit"
                                class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-800
                                       focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                       @error('unit') border-red-400 @enderror transition bg-white"
                                required>
                            <option value="" disabled {{ old('unit') ? '' : 'selected' }}>Pilih satuan...</option>
                            <option value="Karung (50kg)" {{ old('unit') === 'Karung (50kg)' ? 'selected' : '' }}>Karung (50kg)</option>
                            <option value="Karung (40kg)" {{ old('unit') === 'Karung (40kg)' ? 'selected' : '' }}>Karung (40kg)</option>
                            <option value="Karung (25kg)" {{ old('unit') === 'Karung (25kg)' ? 'selected' : '' }}>Karung (25kg)</option>
                            <option value="Liter"         {{ old('unit') === 'Liter'         ? 'selected' : '' }}>Liter</option>
                        </select>
                        @error('unit')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Stok Awal & Batas Aman (2 kolom) --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Stok Awal <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="stock" name="stock"
                               value="{{ old('stock', 0) }}"
                               min="0"
                               placeholder="0"
                               class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-800
                                      focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                      @error('stock') border-red-400 @enderror transition"
                               required />
                        @error('stock')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="safe_limit" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Batas Aman <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="safe_limit" name="safe_limit"
                               value="{{ old('safe_limit', 20) }}"
                               min="0"
                               placeholder="20"
                               class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-800
                                      focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
                                      @error('safe_limit') border-red-400 @enderror transition"
                               required />
                        <p class="mt-1 text-xs text-gray-400">Peringatan muncul jika stok ≤ nilai ini</p>
                        @error('safe_limit')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition">
                        Simpan Produk
                    </button>
                    <a href="{{ route('inventaris.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</x-app-layout>