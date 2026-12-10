{{-- [Anggota 1 | dev-anggota1] Task: Halaman tampilan form login Teknisi/Admin --}}
@extends('layouts.app')

@section('title', 'Login Teknisi & Admin')

@section('content')
<div class="max-w-md mx-auto my-8 sm:my-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/70">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-user-shield text-base"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-slate-900">Login Teknisi / Admin</h1>
                    <p class="text-xs text-slate-500">Masuk untuk mengelola tiket, status perbaikan, &amp; rekap.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="teknisi@labpulse.test"
                        class="w-full bg-white border border-slate-300 rounded-lg pl-10 pr-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition @error('email') border-rose-400 @enderror"
                    >
                </div>
                @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Password <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full bg-white border border-slate-300 rounded-lg pl-10 pr-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition @error('password') border-rose-400 @enderror"
                    >
                </div>
                @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center space-x-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500/20">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('laporan.index') }}" class="text-xs text-slate-500 hover:text-blue-600 transition">
                    Kembali ke Beranda
                </a>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition flex items-center justify-center">
                <i class="fa-solid fa-right-to-bracket mr-2"></i>
                Masuk
            </button>
        </form>

        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-500 text-center">
            Pelapor (mahasiswa/dosen) tidak perlu login untuk membuat laporan kerusakan.
        </div>
    </div>
</div>
@endsection
