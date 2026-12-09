@extends('layouts.app')

@section('title', 'Data Guru PPLG')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <!-- Header & Pencarian -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B4332]">Data Guru Produktif PPLG</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar tenaga pendidik dan instruktur kejuruan PPLG.</p>
        </div>

        <form action="{{ route('data-guru') }}" method="GET" class="flex gap-2 w-full md:w-80">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau mapel..."
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Grid Kartu Guru -->
    @if($gurus->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
            <p class="text-slate-500 text-sm">Belum ada data guru yang ditemukan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($gurus as $guru)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 transition group">
                <div class="h-48 bg-[#D8E2DC] flex items-center justify-center overflow-hidden relative">
                    @if($guru->foto)
                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-20 h-20 rounded-full bg-[#1B4332] text-emerald-300 flex items-center justify-center text-2xl font-bold">
                            {{ strtoupper(substr($guru->nama, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div class="p-5">
                    <span class="inline-block px-2.5 py-1 rounded-md bg-[#D8E2DC] text-[#1B4332] text-[11px] font-bold mb-2">
                        {{ $guru->mapel }}
                    </span>
                    <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $guru->nama }}</h3>
                    @if($guru->nip)
                        <p class="text-xs text-slate-400 mt-1">NIP. {{ $guru->nip }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection