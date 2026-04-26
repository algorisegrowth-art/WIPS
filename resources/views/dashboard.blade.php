<x-app-layout>
    <x-slot name="title">Dashboard - Sumber Tani 2</x-slot>
    <x-slot name="header">Dashboard Ringkasan</x-slot>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-500" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Jenis Pupuk</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalJenisPupuk }} <span class="text-base font-semibold">Item</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-500" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                    <polyline points="16 7 22 7 22 13"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Stok Tersedia</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalStok }} <span class="text-base font-semibold">Unit</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-500" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Stok Menipis</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stokMenipis }} <span class="text-base font-semibold">Item</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-500" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Estimasi Nilai Stok</p>
                <p class="text-xl font-bold text-gray-800">Rp {{ number_format($estimasiNilai, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>

    {{-- Peringatan Stok Menipis --}}
    @if($peringatanStok->isNotEmpty())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-5 mb-6">
        <div class="flex items-center gap-2 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <p class="text-red-700 font-bold text-sm">Peringatan: Stok Menipis ({{ $peringatanStok->count() }} item)</p>
        </div>
        <ul class="space-y-1 pl-2">
            @foreach($peringatanStok as $item)
            <li class="text-sm text-red-600 flex items-center gap-1 flex-wrap">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block flex-shrink-0"></span>
                {{ $item['nama'] }} — Sisa:
                <strong class="mx-1">{{ $item['sisa'] }} {{ $item['satuan'] }}</strong>
                <span class="text-red-400">(Batas aman: {{ $item['batas'] }})</span>
            </li>
            @endforeach
        </ul>
    </div>
    @else
    <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-5 mb-6">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <p class="text-green-700 font-bold text-sm">Semua stok dalam kondisi aman.</p>
        </div>
    </div>
    @endif

    {{-- Informasi Kios --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-3">Informasi Kios</h2>
        <p class="text-sm text-gray-600 leading-relaxed mb-5">
            Sistem ini mencatat ketersediaan pupuk subsidi dan non-subsidi di Kios Sumber Tani 2, Ciruas.
            Pastikan untuk selalu memperbarui stok barang masuk dari distributor dan barang keluar (penjualan ke petani)
            agar data tetap akurat.
        </p>
        <a href="{{ route('inventaris.index') }}"
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
            Kelola Stok Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"/>
                <polyline points="12 5 19 12 12 19"/>
            </svg>
        </a>
    </div>

</x-app-layout>