<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SMK - PPLG') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://bunny.net">
    <link href="https://bunny.net" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://tailwindcss.com"></script>
    @endif
</head>
<body class="bg-[#165336] text-white min-h-screen flex flex-col justify-between p-6 lg:p-12 font-['Instrument_Sans']">

    <!-- Navigasi Login/Dashboard di Kanan Atas -->
    <header class="w-full max-w-6xl mx-auto flex justify-end text-sm">
        @if (Route::has('login'))
            <nav class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg border border-white/30 hover:bg-white/10 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg hover:bg-white/10 transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg border border-white/30 hover:bg-white/10 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Konten Utama -->
    <main class="w-full max-w-6xl mx-auto my-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-12">
        
        <!-- Bagian Kiri: Teks Deskripsi -->
        <div class="space-y-4">
            <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-xs font-medium tracking-wider uppercase text-emerald-200">
                Kompetensi Keahlian
            </span>
            <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                Jurusan PPLG di SMK
            </h1>
            <p class="text-white/80 text-lg leading-relaxed max-w-md">
                Belajar pemrograman web, aplikasi desktop, situs interaktif, hingga pengembangan perangkat lunak dan gim.
            </p>
        </div>

        <!-- Bagian Kanan: Kartu Profil PPLG dengan Foto Baru -->
        <div class="flex justify-center lg:justify-end">
            <div class="bg-[#E3ECE7] text-[#143D29] w-72 sm:w-80 p-8 rounded-3xl shadow-xl flex flex-col items-center text-center">
                
                <!-- FOTO BARU MENGGANTIKAN KOTAK HURUF P -->
                <img 
                    <img src="{{ asset('images/pplg.jpg') }}" alt="Foto PPLG" class="w-32 h-32 object-cover rounded-2xl mb-4">

                    alt="Foto PPLG" 
                    class="w-32 h-32 object-cover rounded-2xl mb-6 shadow-md"
                >

                <!-- Judul & Subjudul Kartu -->
                <h2 class="text-2xl font-bold tracking-wide text-[#143D29]">
                    PPLG
                </h2>
                <p class="text-sm text-[#143D29]/70 mt-1 font-medium">
                    Software & Game Dev
                </p>

            </div>
        </div>

    </main>

    <!-- Footer Kosong untuk Keseimbangan Layout -->
    <footer class="w-full max-w-6xl mx-auto text-center text-xs text-white/50">
        &copy; {{ date('Y') }} {{ config('app.name', 'SMK') }}. All rights reserved.
    </footer>

</body>
</html>

