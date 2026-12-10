{{-- [Anggota 1 | dev-anggota1] Task: Formulir pembuatan laporan kerusakan lab responsif --}}
@extends('layouts.app')

@section('title', 'Buat Laporan Kerusakan')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500">
        <a href="{{ route('laporan.index') }}" class="hover:text-blue-600 transition">
            <i class="fa-solid fa-house"></i>
        </a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <a href="{{ route('laporan.index') }}" class="hover:text-blue-600 transition">Laporan Kerusakan</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Buat Laporan Baru</span>
    </nav>

    <!-- Main Card -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">

        <!-- Card Header -->
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-clipboard-plus text-base"></i>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-800">Formulir Laporan Kerusakan</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Catat kendala pada fasilitas, PC, atau jaringan laboratorium komputer.</p>
                </div>
            </div>
            <a href="{{ route('laporan.index') }}" class="self-start sm:self-auto px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-300 transition whitespace-nowrap">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>

        <!-- Form Body -->
        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-6">
            @csrf

            <!-- Section 1: Informasi Pelapor -->
            <div>
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>1. Data Diri Pelapor</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="nama_pelapor" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nama_pelapor" 
                            id="nama_pelapor" 
                            value="{{ old('nama_pelapor') }}" 
                            required 
                            placeholder="Contoh: Budi Santoso"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                        @error('nama_pelapor')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nim_nip" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            NIM / NIP / ID
                        </label>
                        <input 
                            type="text" 
                            name="nim_nip" 
                            id="nim_nip" 
                            value="{{ old('nim_nip') }}" 
                            placeholder="Contoh: 2205011045"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                        @error('nim_nip')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kontak" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            No. WhatsApp / HP
                        </label>
                        <input 
                            type="text" 
                            name="kontak" 
                            id="kontak" 
                            value="{{ old('kontak') }}" 
                            placeholder="Contoh: 081234567890"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                        @error('kontak')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Lokasi & Perangkat -->
            <div class="pt-4 border-t border-slate-200">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>2. Lokasi & Identitas Perangkat</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_lab" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Ruang Laboratorium <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="nama_lab" 
                            id="nama_lab" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                            <option value="">-- Pilih Ruang Laboratorium --</option>
                            @foreach($labs as $labItem)
                                <option value="{{ $labItem }}" {{ old('nama_lab') === $labItem ? 'selected' : '' }}>
                                    {{ $labItem }}
                                </option>
                            @endforeach
                        </select>
                        @error('nama_lab')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nomor_perangkat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nomor PC / Perangkat <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="nomor_perangkat" 
                            id="nomor_perangkat" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition font-medium"
                        >
                            <option value="">-- Pilih Nomor PC / Perangkat --</option>
                            @foreach($perangkatList as $groupName => $devices)
                                <optgroup label="{{ $groupName }}">
                                    @foreach($devices as $device)
                                        <option value="{{ $device }}" {{ old('nomor_perangkat') === $device ? 'selected' : '' }}>
                                            {{ $device }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('nomor_perangkat')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 3: Klasifikasi & Detail Kerusakan -->
            <div class="pt-4 border-t border-slate-200">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>3. Klasifikasi & Rincian Gejala Kerusakan</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kategori Kerusakan <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="kategori" 
                            id="kategori" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoriList as $kKey => $kVal)
                                <option value="{{ $kKey }}" {{ old('kategori') === $kKey ? 'selected' : '' }}>
                                    {{ $kVal }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tingkat_urgensi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tingkat Urgensi / Prioritas <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="tingkat_urgensi" 
                            id="tingkat_urgensi" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                            @foreach($urgensiList as $uKey => $uVal)
                                <option value="{{ $uKey }}" {{ old('tingkat_urgensi', 'sedang') === $uKey ? 'selected' : '' }}>
                                    {{ $uVal }}
                                </option>
                            @endforeach
                        </select>
                        @error('tingkat_urgensi')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Deskripsi Lengkap Kerusakan <span class="text-rose-500">*</span>
                    </label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi" 
                        rows="4" 
                        required 
                        placeholder="Uraikan kendala yang terjadi, gejala awal, pesan error yang muncul, dsb..."
                        class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Unggah Bukti Foto Kerusakan (Opsional)
                    </label>
                    <div class="p-4 border border-dashed border-slate-300 rounded-lg bg-slate-50 text-center">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-400 mb-1"></i>
                        <p class="text-xs text-slate-600 font-medium">Pilih file foto pendukung (JPG, PNG, atau WEBP - Maks. 4MB)</p>
                        <input 
                            type="file" 
                            name="foto_kerusakan" 
                            id="foto_kerusakan" 
                            accept="image/*" 
                            class="mt-2 block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-medium file:bg-white file:text-slate-700 hover:file:bg-slate-100 cursor-pointer"
                        >
                    </div>
                    @error('foto_kerusakan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Section -->
            <div class="pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-slate-500 flex items-center space-x-1.5">
                    <i class="fa-solid fa-circle-info text-blue-500"></i>
                    <span>Laporan akan diteruskan ke tim pengelola lab komputer.</span>
                </div>
                <div class="flex items-center space-x-2.5 w-full sm:w-auto">
                    <a href="{{ route('laporan.index') }}" class="w-1/2 sm:w-auto px-4 py-2 rounded-lg text-xs font-medium text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-50 border border-slate-300 transition text-center">
                        Batal
                    </a>
                    <button type="submit" class="w-1/2 sm:w-auto px-5 py-2 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition text-center">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Laporan
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>
@endsection
