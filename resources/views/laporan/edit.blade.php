{{-- [Anggota 1 | dev-anggota1] Task: Formulir edit data laporan & catatan teknisi --}}
@extends('layouts.app')

@section('title', 'Edit Laporan #' . $laporan->kode_laporan)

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
        <a href="{{ route('laporan.show', $laporan) }}" class="hover:text-blue-600 transition">#{{ $laporan->kode_laporan }}</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-medium">Edit Tiket</span>
    </nav>

    <!-- Main Card -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">

        <!-- Card Header -->
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-pen-to-square text-base"></i>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-800">Edit Laporan #{{ $laporan->kode_laporan }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui rincian kerusakan, data pelapor, atau status penanganan.</p>
                </div>
            </div>
            <a href="{{ route('laporan.show', $laporan) }}" class="self-start sm:self-auto px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-300 transition whitespace-nowrap">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>

        <!-- Form Body -->
        <form action="{{ route('laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-6">
            @csrf
            @method('PUT')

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
                            value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}" 
                            required 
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
                            value="{{ old('nim_nip', $laporan->nim_nip) }}" 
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
                            value="{{ old('kontak', $laporan->kontak) }}" 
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
                            @foreach($labs as $labItem)
                                <option value="{{ $labItem }}" {{ old('nama_lab', $laporan->nama_lab) === $labItem ? 'selected' : '' }}>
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
                            @php
                                $selectedVal = old('nomor_perangkat', $laporan->nomor_perangkat);
                                $allDevices = collect($perangkatList)->flatten()->all();
                            @endphp
                            @if($selectedVal && !in_array($selectedVal, $allDevices))
                                <option value="{{ $selectedVal }}" selected>{{ $selectedVal }} (Tersimpan)</option>
                            @endif
                            @foreach($perangkatList as $groupName => $devices)
                                <optgroup label="{{ $groupName }}">
                                    @foreach($devices as $device)
                                        <option value="{{ $device }}" {{ $selectedVal === $device ? 'selected' : '' }}>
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

            <!-- Section 3: Klasifikasi & Status -->
            <div class="pt-4 border-t border-slate-200">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>3. Klasifikasi & Status Penanganan</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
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
                            @foreach($kategoriList as $kKey => $kVal)
                                <option value="{{ $kKey }}" {{ old('kategori', $laporan->kategori) === $kKey ? 'selected' : '' }}>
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
                            Tingkat Urgensi <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="tingkat_urgensi" 
                            id="tingkat_urgensi" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                            @foreach($urgensiList as $uKey => $uVal)
                                <option value="{{ $uKey }}" {{ old('tingkat_urgensi', $laporan->tingkat_urgensi) === $uKey ? 'selected' : '' }}>
                                    {{ $uVal }}
                                </option>
                            @endforeach
                        </select>
                        @error('tingkat_urgensi')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Status Tiket <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="status" 
                            id="status" 
                            required 
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition font-medium"
                        >
                            @foreach($statusList as $sKey => $sVal)
                                <option value="{{ $sKey }}" {{ old('status', $laporan->status) === $sKey ? 'selected' : '' }}>
                                    {{ $sVal }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Deskripsi Kerusakan <span class="text-rose-500">*</span>
                    </label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi" 
                        rows="3" 
                        required 
                        class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                    >{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section 4: Catatan Teknisi & Foto -->
            <div class="pt-4 border-t border-slate-200">
                <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>4. Tindakan Teknisi & Foto Lampiran</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nama_petugas" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Petugas / Teknisi
                        </label>
                        <input 
                            type="text" 
                            name="nama_petugas" 
                            id="nama_petugas" 
                            value="{{ old('nama_petugas', $laporan->nama_petugas) }}" 
                            placeholder="Teknisi penanggung jawab"
                            class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Ganti Foto Bukti (Opsional)
                        </label>
                        <input 
                            type="file" 
                            name="foto_kerusakan" 
                            accept="image/*" 
                            class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-medium file:bg-white file:text-slate-700 hover:file:bg-slate-100 cursor-pointer"
                        >
                        @if($laporan->foto_kerusakan)
                            <p class="text-[11px] text-slate-500 mt-1">
                                <i class="fa-solid fa-check text-emerald-600 mr-1"></i> Foto tersimpan: <a href="{{ asset('storage/' . $laporan->foto_kerusakan) }}" target="_blank" class="text-blue-600 underline">Lihat Foto</a>
                            </p>
                        @endif
                    </div>
                </div>

                <div>
                    <label for="catatan_petugas" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Catatan Tindakan / Solusi Teknisi
                    </label>
                    <textarea 
                        name="catatan_petugas" 
                        id="catatan_petugas" 
                        rows="3" 
                        placeholder="Uraikan tindakan perbaikan yang telah dilakukan..."
                        class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                    >{{ old('catatan_petugas', $laporan->catatan_petugas) }}</textarea>
                </div>
            </div>

            <!-- Submit Section -->
            <div class="pt-5 border-t border-slate-200 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                <a href="{{ route('laporan.show', $laporan) }}" class="w-full sm:w-auto px-4 py-2 rounded-lg text-xs font-medium text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-50 border border-slate-300 transition text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition text-center">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
