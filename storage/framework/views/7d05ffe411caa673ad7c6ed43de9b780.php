

<?php $__env->startSection('title', 'Dashboard Admin - Kelola Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto px-4 py-10">
    <!-- Header Admin -->
    <div class="bg-[#1B4332] text-white rounded-3xl p-6 sm:p-8 mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-lg">
        <div>
            <span class="text-xs uppercase tracking-widest text-emerald-300 font-bold">Panel Kontrol Admin</span>
            <h1 class="text-2xl font-extrabold mt-1">Manajemen Data Guru PPLG</h1>
            <p class="text-xs text-emerald-100/80 mt-1">Halo, <?php echo e(Auth::user()->name); ?>! Tambah, ubah, atau hapus data guru yang tampil di halaman publik.</p>
        </div>
        <div class="bg-white/10 px-4 py-3 rounded-2xl border border-white/15 text-center">
            <span class="text-2xl font-black text-emerald-300 block"><?php echo e($gurus->count()); ?></span>
            <span class="text-[11px] text-emerald-100">Total Guru</span>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-12 gap-8">
        <!-- Form Tambah Guru -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 sticky top-24">
                <h2 class="text-base font-bold text-[#1B4332] mb-4 pb-3 border-b">Tambah Guru Baru</h2>
                <form action="<?php echo e(route('admin.guru.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">NIP (Opsional)</label>
                        <input type="text" name="nip" placeholder="19850101..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap & Gelar *</label>
                        <input type="text" name="nama" required placeholder="Contoh: Budi Santoso, S.Kom." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Mata Pelajaran *</label>
                        <input type="text" name="mapel" required placeholder="Contoh: Pemrograman Web & Gim" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Foto Profil</label>
                        <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#D8E2DC] file:text-[#1B4332] hover:file:bg-emerald-200">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold text-sm transition">
                        + Simpan Data Guru
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Guru -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#D8E2DC]/60 text-[#1B4332] text-xs uppercase tracking-wider">
                                <th class="py-3.5 px-4 font-bold">Guru</th>
                                <th class="py-3.5 px-4 font-bold">Mata Pelajaran</th>
                                <th class="py-3.5 px-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4 flex items-center gap-3">
                                    <?php if($guru->foto): ?>
                                        <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" class="w-10 h-10 rounded-full object-cover border">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded-full bg-[#1B4332] text-emerald-300 flex items-center justify-center font-bold text-xs">
                                            <?php echo e(strtoupper(substr($guru->nama, 0, 1))); ?>

                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="font-bold text-slate-800"><?php echo e($guru->nama); ?></p>
                                        <p class="text-xs text-slate-400"><?php echo e($guru->nip ?? 'Non-NIP'); ?></p>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#D8E2DC] text-[#1B4332] text-xs font-semibold">
                                        <?php echo e($guru->mapel); ?>

                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <!-- TOMBOL EDIT DITAMBAHKAN DI SINI -->
                                        <a href="<?php echo e(route('admin.guru.edit', $guru)); ?>" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-500 text-amber-600 hover:text-white text-xs font-semibold transition">
                                            Edit
                                        </a>

                                        <form action="<?php echo e(route('admin.guru.destroy', $guru)); ?>" method="POST" onsubmit="return confirm('Hapus data guru ini?');" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-500 text-red-600 hover:text-white text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-400 text-sm">Belum ada data guru. Silakan tambahkan melalui formulir di samping.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>