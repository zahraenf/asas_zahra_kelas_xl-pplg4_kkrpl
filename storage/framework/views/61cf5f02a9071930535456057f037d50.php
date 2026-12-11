

<?php $__env->startSection('title', 'Data Guru PPLG'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto px-4 py-12">
    <!-- Header & Pencarian -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B4332]">Data Guru Produktif PPLG</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar tenaga pendidik dan instruktur kejuruan PPLG.</p>
        </div>

        <form action="<?php echo e(route('data-guru')); ?>" method="GET" class="flex gap-2 w-full md:w-80">
            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama atau mapel..."
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Grid Kartu Guru -->
    <?php if($gurus->isEmpty()): ?>
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
            <p class="text-slate-500 text-sm">Belum ada data guru yang ditemukan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 transition group">
                <div class="h-48 bg-[#D8E2DC] flex items-center justify-center overflow-hidden relative">
                    <?php if($guru->foto): ?>
                        <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" alt="<?php echo e($guru->nama); ?>" class="w-24 h-24 rounded-full object-cover border-2 border-[#1B4332] group-hover:scale-105 transition duration-300">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/guru.jpg')); ?>" alt="<?php echo e($guru->nama); ?>" class="w-24 h-24 rounded-full object-cover border-2 border-[#1B4332] group-hover:scale-105 transition duration-300">
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <span class="inline-block px-2.5 py-1 rounded-md bg-[#D8E2DC] text-[#1B4332] text-[11px] font-bold mb-2">
                        <?php echo e($guru->mapel); ?>

                    </span>
                    <h3 class="font-bold text-slate-900 text-base leading-snug"><?php echo e($guru->nama); ?></h3>
                    <?php if($guru->nip): ?>
                        <p class="text-xs text-slate-400 mt-1">NIP. <?php echo e($guru->nip); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/tamu/data-guru.blade.php ENDPATH**/ ?>