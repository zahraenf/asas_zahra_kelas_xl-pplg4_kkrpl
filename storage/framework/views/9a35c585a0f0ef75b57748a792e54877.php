

<?php $__env->startSection('title', 'About - Profil Pengembang'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-slate-50 py-12 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-lg overflow-hidden border border-slate-200/80">
        
        <!-- Header Banner Hijau -->
        <div class="h-36 bg-gradient-to-r from-[#184332] to-[#2D6A4F]"></div>

        <!-- Bagian Foto Profil & Identitas -->
        <div class="px-6 pb-10 text-center relative">
            
            <!-- FOTO PROFIL BULAT -->
            <div class="-mt-16 mb-4 flex justify-center">
                <img 
                    src="<?php echo e(asset('images/foto-zahra.jpeg')); ?>" 
                    alt="Zahra Nur Pebrianti" 
                    class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md bg-[#D8E2DC]"
                >
            </div>

            <!-- Nama & Badge Kelas -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                Zahra Nur Pebrianti
            </h1>
            <span class="inline-block mt-2 px-4 py-1 rounded-full bg-[#184332] text-white text-xs font-bold tracking-wider uppercase">
                XI PPLG 4
            </span>

            <!-- Deskripsi Singkat di Dalam Kotak -->
            <div class="mt-6 max-w-xl mx-auto bg-slate-50 border border-slate-200/80 rounded-2xl p-6 shadow-sm">
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Siswi Kompetensi Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) di SMK Negeri 4 Tasikmalaya. Website ini dibuat sebagai proyek pembelajaran pengembangan aplikasi web modern menggunakan framework Laravel dan Tailwind CSS.
                </p>
            </div>

            <!-- Informasi Tambahan -->
            <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="block text-xs text-slate-400 font-medium">Sekolah</span>
                    <span class="font-bold text-slate-800">SMKN 4 Tasikmalaya</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="block text-xs text-slate-400 font-medium">Jurusan</span>
                    <span class="font-bold text-slate-800">PPLG</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="block text-xs text-slate-400 font-medium">Teknologi</span>
                    <span class="font-bold text-slate-800">Laravel & Tailwind</span>
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div class="mt-8">
                <a href="<?php echo e(url('/')); ?>" class="inline-block px-6 py-2.5 rounded-xl bg-[#184332] hover:bg-[#2D6A4F] text-white font-semibold text-sm transition shadow">
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/tamu/about.blade.php ENDPATH**/ ?>