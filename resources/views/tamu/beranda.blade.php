 @extends('layouts.app')

@section('title', 'Beranda - Jurusan PPLG')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-[#184332] via-[#2D6A4F] to-[#184332] text-white py-16 px-4 relative overflow-hidden">
    <div class="max-w-6xl mx-auto grid md:grid-cols-12 gap-8 items-center relative z-10">
        <div class="md:col-span-7 space-y-5">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-emerald-200 text-xs font-semibold tracking-wider uppercase">
                Kompetensi Keahlian Unggulan
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight">
                JURUSAN <span class="text-emerald-300">PPLG</span>
            </h1>
            <p class="text-emerald-50/90 text-sm sm:text-base leading-relaxed max-w-2xl">
                Pengembangan Perangkat Lunak dan Gim (PPLG) adalah kompetensi keahlian di SMK yang mempelajari pengembangan, pengujian, dan pemeliharaan aplikasi desktop, situs web, serta gim, mencakup pemrograman, basis data, dan rekayasa perangkat lunak modern.
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('data-guru') }}" class="px-6 py-3 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-950/30">
                    Lihat Data Pengajar
                </a>
                <a href="#fasilitas" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                    Fasilitas Jurusan
                </a>
            </div>
        </div>

        <!-- Card Logo PPLG ala Desain Figma -->
        <div class="md:col-span-5 flex justify-center">
            <div class="w-64 h-64 sm:w-72 sm:h-72 rounded-3xl bg-[#D8E2DC] p-6 shadow-2xl border-4 border-white/20 flex flex-col items-center justify-center transform hover:scale-105 transition">
                
                <!-- FOTO BARU MENGGANTIKAN HURUF P -->
                <img src="{{ asset('images/pplg.png') }}" alt="Foto PPLG" class="w-32 h-32 rounded-2xl object-cover shadow-inner mb-4">

                <span class="font-extrabold text-[#184332] text-xl tracking-widest">PPLG</span>
                <span class="text-xs text-[#184332]/70 font-medium mt-1">Software & Game Dev</span>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Jurusan -->
<section id="fasilitas" class="py-16 px-4 bg-slate-50">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight uppercase">
                Fasilitas Jurusan
            </h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">
                Sarana penunjang praktikum standar industri untuk mendukung kreativitas siswa.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Kartu Fasilitas 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#184332] flex items-center justify-center font-bold text-xl mb-4">
                    💻
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Laboratorium Komputer</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Dilengkapi perangkat PC spesifikasi tinggi untuk kebutuhan pemrograman, desain UI/UX, dan pengembangan gim.
                </p>
            </div>

            <!-- Kartu Fasilitas 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#184332] flex items-center justify-center font-bold text-xl mb-4">
                    🌐
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Jaringan Internet Cepat</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Akses koneksi internet berkecepatan tinggi untuk menunjang pembelajaran berbasis cloud dan riset mandiri.
                </p>
            </div>

            <!-- Kartu Fasilitas 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#184332] flex items-center justify-center font-bold text-xl mb-4">
                    🎮
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Studio Pengembangan Gim</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Ruang kolaborasi kreatif untuk pengujian aplikasi mobile, web interaktif, serta aset 2D/3D game.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
