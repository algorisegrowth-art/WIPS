<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sumber Tani 2</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-sumbertani.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #f0f4f0;
            font-family: 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f0f4f0]">

    <div class="mx-5 w-full max-w-md bg-white rounded-2xl shadow-md px-10 py-10 lg:mx-0">

        <!-- Icon -->
        <div class="flex justify-center mb-4">
            <div class="bg-green-100 p-4 rounded-full">
                🌱
            </div>
        </div>

        <!-- Title -->
        <h1 class="text-center text-2xl font-bold text-gray-800 mb-1">Sumber Tani 2</h1>
        <p class="text-center text-sm text-gray-500 mb-7">Sistem Manajemen Inventaris</p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 text-center">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 text-center">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username / Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <div class="flex items-center border border-gray-300 rounded-lg px-3 py-1 bg-white focus-within:ring-2 focus-within:ring-green-400 focus-within:border-green-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan username"
                        class="w-full text-sm text-gray-700 placeholder-gray-400 bg-transparent outline-none border-none focus:ring-0 px-2 py-2"
                    />
                </div>
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="flex items-center border border-gray-300 rounded-lg px-3 py-1 bg-white focus-within:ring-2 focus-within:ring-green-400 focus-within:border-green-400 transition">
                    <!-- Lock icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full text-sm text-gray-700 placeholder-gray-400 bg-transparent outline-none border-none focus:ring-0 px-2 py-2"
                    />
                    <!-- Toggle show/hide password -->
                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition focus:outline-none"
                        title="Tampilkan/sembunyikan password"
                    >
                        <!-- Eye icon (default: password tersembunyi) -->
                        <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <!-- Eye-off icon (saat password ditampilkan) -->
                        <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700 active:bg-green-800 text-white font-semibold py-3 rounded-lg transition duration-200 text-sm tracking-wide"
            >
                Masuk Sistem
            </button>

        </form>

        {{-- <!-- Divider -->
        <div class="flex items-center gap-3 my-5">
            <div class="flex-1 h-px bg-gray-200"></div>
            <span class="text-xs text-gray-400">atau</span>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        <!-- Register Button -->
        <a
            href="{{ route('register') }}"
            class="w-full flex items-center justify-center gap-2 border border-green-600 text-green-700 hover:bg-green-50 font-semibold py-3 rounded-lg transition duration-200 text-sm tracking-wide"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <line x1="19" y1="8" x2="19" y2="14"/>
                <line x1="22" y1="11" x2="16" y2="11"/>
            </svg>
            Buat Akun Baru
        </a> --}}

    </div>

    <script>
        function togglePassword() {
            const input     = document.getElementById('password');
            const iconEye    = document.getElementById('icon-eye');
            const iconEyeOff = document.getElementById('icon-eye-off');

            if (input.type === 'password') {
                input.type = 'text';
                iconEye.classList.add('hidden');
                iconEyeOff.classList.remove('hidden');
            } else {
                input.type = 'password';
                iconEye.classList.remove('hidden');
                iconEyeOff.classList.add('hidden');
            }
        }
    </script>

</body>
</html>