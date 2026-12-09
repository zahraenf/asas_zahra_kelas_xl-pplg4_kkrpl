

<?php $__env->startSection('title', 'Login Admin - PPLG'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden">
        <div class="bg-[#1B4332] px-8 py-8 text-center text-white">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center mb-3">
                <span class="text-2xl font-black text-emerald-300">P</span>
            </div>
            <h1 class="text-xl font-bold">Login Administrator</h1>
            <p class="text-xs text-emerald-200/80 mt-1">Masuk untuk mengelola data jurusan & data guru</p>
        </div>

        <form action="<?php echo e(route('login.post')); ?>" method="POST" class="p-8 space-y-5">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-medium">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Admin</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="admin@pplg.sch.id"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-[#1B4332] focus:ring-[#1B4332]">
                    Ingat saya
                </label>
                <a href="<?php echo e(route('beranda')); ?>" class="text-[#1B4332] font-semibold hover:underline">
                    &larr; Kembali ke Tamu
                </a>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold text-sm transition shadow-lg shadow-emerald-950/20">
                Masuk ke Dashboard Admin
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/auth/login.blade.php ENDPATH**/ ?>