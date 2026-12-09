

<?php $__env->startSection('title', 'About - Profil Pengembang'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200/70">
        <!-- Banner Atas -->
        <div class="h-36 bg-gradient-to-r from-[#1B4332] to-[#2D6A4F] relative"></div>

        <!-- Avatar & Profil -->
        <div class="px-6 sm:px-10 pb-10 text-center -mt-16 relative">
            <div class="w-32 h-32 mx-auto rounded-full bg-[#D8E2DC] border-4 border-white shadow-lg flex items-center justify-center overflow-hidden">
                <span class="text-4xl font-extrabold text-[#1B4332]">ZN</span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-900 mt-4">Zahra Nur Pebrianti</h1>
            <span class="inline-block mt-1 px-3 py-1 rounded-full bg-[#1B4332] text-emerald-300 text-xs font-semibold">
                XI PPLG 4
            </span>

            <!-- Kartu Informasi Singkat -->
            <div class="mt-8 bg-[#D8E2DC]/60 rounded-2xl p-6 text-left border border-[#1B4332]/10">
                <h2 class="text-sm font-bold text-[#1B4332] uppercase tracking-wider mb-2">Informasi Singkat</h2>
                <p class="text-sm text-slate-700 leading-relaxed">
                    Saya adalah siswa SMK jurusan PPLG dengan minat di pengembangan perangkat lunak dan gim. Website ini dirancang untuk menyajikan informasi profil jurusan, fasilitas laboratorium, serta direktori tenaga pendidik secara modern dan terstruktur.
                </p>
            </div>

            <!-- Badge Jurusan & Sekolah -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                <div class="p-4 rounded-2xl bg-[#F4F7F5] border border-slate-200 text-left">
                    <span class="text-[11px] font-semibold text-slate-400 uppercase block">Jurusan</span>
                    <span class="text-sm font-bold text-[#1B4332]">Pengembangan Perangkat Lunak & Gim</span>
                </div>
                <div class="p-4 rounded-2xl bg-[#F4F7F5] border border-slate-200 text-left">
                    <span class="text-[11px] font-semibold text-slate-400 uppercase block">Sekolah</span>
                    <span class="text-sm font-bold text-[#1B4332]">SMK Negeri 4 Tasikmalaya</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/tamu/about.blade.php ENDPATH**/ ?>