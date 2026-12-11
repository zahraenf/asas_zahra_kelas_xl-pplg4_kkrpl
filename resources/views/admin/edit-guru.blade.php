@extends('layouts.app')

@section('title', 'Edit Data Guru - Jurusan PPLG')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <!-- Header -->
    <div class="bg-[#1B4332] text-white rounded-3xl p-6 mb-8 flex justify-between items-center shadow-lg">
        <div>
            <span class="text-xs uppercase tracking-widest text-emerald-300 font-bold">Panel Kontrol Admin</span>
            <h1 class="text-2xl font-extrabold mt-1">Edit Data Guru</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl border border-white/15 transition">
            ← Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.guru.update', $guru) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">NIP (Opsional)</label>
                <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" placeholder="19850101..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" name="nama" value="{{ old('nama', $guru->nama) }}" required placeholder="Contoh: Budi Santoso, S.Kom."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Mata Pelajaran *</label>
                <input type="text" name="mapel" value="{{ old('mapel', $guru->mapel) }}" required placeholder="Contoh: Pemrograman Web & Gim"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-[#1B4332] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Foto Profil (Kosongkan jika tidak ingin diubah)</label>
                @if($guru->foto)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto Guru" class="w-12 h-12 rounded-full object-cover border">
                        <span class="text-xs text-slate-500">Foto saat ini</span>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-semibold file:bg-[#D8E2DC] file:text-[#1B4332] hover:file:bg-emerald-200">
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="flex-1 bg-[#1B4332] hover:bg-[#2D6A4F] text-white font-bold py-2.5 px-4 rounded-xl text-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
