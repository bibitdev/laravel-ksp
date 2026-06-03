<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KSP DGRJ') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">

    <div class="min-h-screen flex">

        {{-- Sisi Kiri: Branding --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-700 via-blue-800 to-blue-900 flex-col items-center justify-center p-12 relative overflow-hidden">
            {{-- Decorative circles --}}
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-white/5 rounded-full"></div>

            <div class="relative z-10 text-center max-w-sm">
                {{-- Logo --}}
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold text-white leading-tight mb-3">
                    KSP Dwi Gayatri<br>Reswara Jaya
                </h1>
                <p class="text-blue-200 text-base leading-relaxed">
                    Sistem Informasi Koperasi Simpan Pinjam yang modern dan terpercaya untuk pelayanan anggota yang lebih baik.
                </p>

                {{-- Stats --}}
                <div class="mt-10 grid grid-cols-3 gap-4">
                    <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <p class="text-white font-bold text-xl">Aman</p>
                        <p class="text-blue-200 text-xs mt-1">Data Terenkripsi</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <p class="text-white font-bold text-xl">Cepat</p>
                        <p class="text-blue-200 text-xs mt-1">Proses Real-time</p>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                        <p class="text-white font-bold text-xl">Mudah</p>
                        <p class="text-blue-200 text-xs mt-1">Antarmuka Intuitif</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Form --}}
        <div class="w-full lg:w-1/2 flex flex-col items-center justify-center px-6 py-12 sm:px-12">

            {{-- Logo mobile --}}
            <div class="flex items-center gap-3 mb-8 lg:hidden">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900 text-sm">KSP DGRJ</p>
                    <p class="text-xs text-gray-500">Dwi Gayatri Reswara Jaya</p>
                </div>
            </div>

            <div class="w-full max-w-sm">
                {{ $slot }}
            </div>

            <p class="mt-10 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} KSP Dwi Gayatri Reswara Jaya
            </p>
        </div>
    </div>

</body>
</html>
