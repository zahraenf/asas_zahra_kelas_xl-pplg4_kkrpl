

<?php $__env->startSection('title', 'Beranda - Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="bg-gradient-to-br from-[#1B4332] via-[#2D6A4F] to-[#1B4332] text-white py-16 px-4 relative overflow-hidden">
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
                <a href="<?php echo e(route('data-guru')); ?>" class="px-6 py-3 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-bold text-sm transition shadow-lg shadow-emerald-950/30">
                    Lihat Data Pengajar
                </a>
                <a href="#fasilitas" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                    Fasilitas Jurusan
                </a>
            </div>
        </div>

        <!-- Card Logo PPLG ala Desain Figma -->
        <div class="md:col-span-5 flex justify-center">
            <div class="w-64 h-64 sm:w-72 sm:h-72 rounded-3xl bg-[#D8E2DC] p-6 shadow-2xl border-4 border-white/20 flex flex-col items-center justify-center transform hover:scale-105 transition duration-300">
                <div class="w-32 h-32 rounded-2xl bg-[#1B4332] flex items-center justify-center shadow-inner mb-4">
                    <span class="text-6xl font-black text-emerald-300 tracking-tighter">P</span>
                </div>
                <span class="font-extrabold text-[#1B4332] text-xl tracking-widest">PPLG</span>
                <span class="text-xs text-slate-600 font-medium mt-1">Software & Game Dev</span>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Jurusan Section (Sesuai Gambar Kedua / Android Compact - 1) -->
<section id="fasilitas" class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center max-w-xl mx-auto mb-12">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1B4332] tracking-tight">FASILITAS JURUSAN</h2>
        <p class="text-slate-500 text-sm mt-2">Sarana penunjang praktikum standar industri untuk mendukung kreativitas siswa.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
            $fasilitas = [
                [
                    'nama' => 'Komputer Spesifikasi Tinggi',
                    'desc' => 'PC workstation siap untuk coding, kompilasi, hingga rendering gim 3D.',
                    'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'
                ],
                [
                    'nama' => 'Ruang Praktek (Lab RPL)',
                    'desc' => 'Laboratorium perangkat lunak nyaman dengan tata ruang kolaboratif.',
                    'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'
                ],
                [
                    'nama' => 'Akses WiFi Berkecepatan Tinggi',
                    'desc' => 'Koneksi internet stabil untuk riset, deployment, dan akses repository.',
                    'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0'
                ],
                [
                    'nama' => 'Ruangan Full AC',
                    'desc' => 'Sirkulasi udara sejuk menjaga fokus dan kenyamanan belajar seharian.',
                    'icon' => 'M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5'
                ],
            ];
        ?>

        <?php $__currentLoopData = $fasilitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-[#D8E2DC]/60 hover:bg-[#D8E2DC] border border-[#1B4332]/15 rounded-2xl p-6 transition duration-300 shadow-sm hover:shadow-md group">
            <div class="w-14 h-14 rounded-2xl bg-[#1B4332] text-emerald-300 flex items-center justify-center mb-5 group-hover:scale-110 transition">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?php echo e($item['icon']); ?>"/>
                </svg>
            </div>
            <h3 class="font-bold text-[#1B4332] text-base mb-2"><?php echo e($item['nama']); ?></h3>
            <p class="text-xs text-slate-600 leading-relaxed"><?php echo e($item['desc']); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/tamu/beranda.blade.php ENDPATH**/ ?>