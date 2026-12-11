<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Jurusan PPLG - SMKN 4 Tasikmalaya'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F7F5] text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-[#1B4332] text-white sticky top-0 z-50 shadow-lg border-b border-emerald-800/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center border border-white/20 group-hover:bg-emerald-500 transition">
                        <span class="font-extrabold text-lg tracking-wider text-emerald-300 group-hover:text-white">P</span>
                    </div>
                    <div>
                        <span class="font-bold text-base tracking-wide block leading-tight">JURUSAN PPLG</span>
                        <span class="text-[11px] text-emerald-200/80 block">SMK Negeri 4 Tasikmalaya</span>
                    </div>
                </a>

                <!-- Menu Links -->
                <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="<?php echo e(route('beranda')); ?>" class="<?php echo e(request()->routeIs('beranda') ? 'text-emerald-300 font-semibold border-b-2 border-emerald-300 pb-1' : 'text-white/80 hover:text-white transition'); ?>">
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('data-guru')); ?>" class="<?php echo e(request()->routeIs('data-guru') ? 'text-emerald-300 font-semibold border-b-2 border-emerald-300 pb-1' : 'text-white/80 hover:text-white transition'); ?>">
                        Data Guru
                    </a>
                    <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'text-emerald-300 font-semibold border-b-2 border-emerald-300 pb-1' : 'text-white/80 hover:text-white transition'); ?>">
                        About
                    </a>
                </div>

                <!-- Tombol Akses Admin / Tamu -->
                <div class="flex items-center gap-3">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs transition shadow">
                            Panel Admin
                        </a>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="px-3 py-2 rounded-xl bg-white/10 hover:bg-red-500/80 text-white text-xs transition">
                                Keluar
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-medium text-xs transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Login Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-[#1B4332] text-emerald-100/70 py-6 mt-16 border-t border-emerald-900">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-center text-xs gap-4">
            <p>&copy; <?php echo e(date('Y')); ?> Pengembangan Perangkat Lunak dan Gim (PPLG). All rights reserved.</p>
            <span class="px-3 py-1 rounded-full bg-white/10 text-emerald-200">
                <?php if(auth()->guard()->check()): ?> Mode Administrator <?php else: ?> Mode Pengunjung (Tamu) <?php endif; ?>
            </span>
        </div>
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/layouts/app.blade.php ENDPATH**/ ?>