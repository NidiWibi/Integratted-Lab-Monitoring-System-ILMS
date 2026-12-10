{{-- [Anggota 1 | dev-anggota1] Task: Detail tiket, timeline progres 3 langkah, profil pelapor, card aksi teknisi --}}
@extends('layouts.app')

@section('title', 'Detail Laporan #' . $laporan->kode_laporan)

@section('content')
<div class="max-w-6xl mx-auto space-y-5">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <nav class="flex items-center space-x-2 text-xs text-slate-500">
            <a href="{{ route('laporan.index') }}" class="hover:text-blue-600 transition">
                <i class="fa-solid fa-house"></i>
            </a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
            <a href="{{ route('laporan.index') }}" class="hover:text-blue-600 transition">Laporan Kerusakan</a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
            <span class="text-slate-800 font-medium">#{{ $laporan->kode_laporan }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('laporan.print', ['search' => $laporan->kode_laporan]) }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition">
                    <i class="fa-solid fa-print mr-1.5"></i> Cetak Tiket
                </a>
                <a href="{{ route('laporan.edit', $laporan) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition">
                    <i class="fa-solid fa-pen-to-square mr-1.5"></i> Edit
                </a>
            @endauth
            <a href="{{ route('laporan.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Status Banner & Ticket Title -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200 font-semibold">
                        #{{ $laporan->kode_laporan }}
                    </span>

                    <!-- Urgency Badge -->
                    @if($laporan->tingkat_urgensi === 'tinggi')
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                            Prioritas Kritis / Tinggi
                        </span>
                    @elseif($laporan->tingkat_urgensi === 'sedang')
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                            Prioritas Sedang
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                            Prioritas Rendah
                        </span>
                    @endif

                    <!-- Category Badge -->
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        {{ $laporan->kategori_label }}
                    </span>
                </div>

                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $laporan->nomor_perangkat }} &bull; {{ $laporan->nama_lab }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Dilaporkan pada <span class="text-slate-700 font-medium">{{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</span> ({{ $laporan->created_at->diffForHumans() }})
                </p>
            </div>

            <!-- Big Status Pill -->
            <div>
                @if($laporan->status === 'menunggu')
                    <div class="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center space-x-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <div>
                            <div class="text-[10px] uppercase font-semibold text-amber-600">Status Saat Ini</div>
                            <div class="text-sm font-bold">Menunggu Tindakan</div>
                        </div>
                    </div>
                @elseif($laporan->status === 'proses')
                    <div class="px-4 py-2.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 flex items-center space-x-3">
                        <i class="fa-solid fa-gear text-blue-600 text-base"></i>
                        <div>
                            <div class="text-[10px] uppercase font-semibold text-blue-600">Status Saat Ini</div>
                            <div class="text-sm font-bold">Sedang Diperbaiki</div>
                        </div>
                    </div>
                @elseif($laporan->status === 'selesai')
                    <div class="px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-3">
                        <i class="fa-solid fa-check text-emerald-600 text-base"></i>
                        <div>
                            <div class="text-[10px] uppercase font-semibold text-emerald-600">Status Saat Ini</div>
                            <div class="text-sm font-bold">Selesai Diperbaiki</div>
                        </div>
                    </div>
                @else
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center space-x-3">
                        <i class="fa-solid fa-ban text-slate-500 text-base"></i>
                        <div>
                            <div class="text-[10px] uppercase font-semibold text-slate-500">Status Saat Ini</div>
                            <div class="text-sm font-bold">Ditolak / Batal</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Progress Timeline Tracker -->
        <div class="mt-6 pt-5 border-t border-slate-200">
            <div class="grid grid-cols-3 gap-2 relative">
                <!-- Line behind steps -->
                <div class="absolute top-4 left-[16.666%] right-[16.666%] h-0.5 bg-slate-200 -z-0"></div>

                <!-- Step 1: Dilaporkan -->
                <div class="text-center relative z-10">
                    <div class="w-8 h-8 mx-auto rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <p class="text-xs font-semibold text-slate-800 mt-1.5">Dilaporkan</p>
                    <p class="text-[10px] text-slate-400">{{ $laporan->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <!-- Step 2: Dalam Tindakan -->
                <div class="text-center relative z-10">
                    <div class="w-8 h-8 mx-auto rounded-full {{ in_array($laporan->status, ['proses', 'selesai']) ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500 border border-slate-300' }} flex items-center justify-center text-xs font-bold">
                        @if(in_array($laporan->status, ['proses', 'selesai']))
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        @else
                            2
                        @endif
                    </div>
                    <p class="text-xs font-semibold {{ in_array($laporan->status, ['proses', 'selesai']) ? 'text-slate-800' : 'text-slate-400' }} mt-1.5">Penanganan</p>
                    <p class="text-[10px] text-slate-400">
                        {{ $laporan->status === 'menunggu' ? 'Menunggu Teknisi' : 'Diproses' }}
                    </p>
                </div>

                <!-- Step 3: Resolusi -->
                <div class="text-center relative z-10">
                    <div class="w-8 h-8 mx-auto rounded-full {{ $laporan->status === 'selesai' ? 'bg-emerald-600 text-white' : ($laporan->status === 'ditolak' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-500 border border-slate-300') }} flex items-center justify-center text-xs font-bold">
                        @if($laporan->status === 'selesai')
                            <i class="fa-solid fa-check"></i>
                        @elseif($laporan->status === 'ditolak')
                            <i class="fa-solid fa-xmark"></i>
                        @else
                            3
                        @endif
                    </div>
                    <p class="text-xs font-semibold {{ in_array($laporan->status, ['selesai', 'ditolak']) ? 'text-slate-800' : 'text-slate-400' }} mt-1.5">
                        {{ $laporan->status === 'ditolak' ? 'Ditolak' : 'Selesai' }}
                    </p>
                    <p class="text-[10px] text-slate-400">
                        {{ $laporan->tanggal_selesai ? $laporan->tanggal_selesai->format('d/m/Y H:i') : ($laporan->status === 'ditolak' ? 'Dibatalkan' : '-') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- Left 2 Cols: Incident Detail & Resolution -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Detail Kerusakan Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4 shadow-sm">
                <div class="flex items-center space-x-2 text-slate-700 text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-file-lines text-blue-600"></i>
                    <span>Rincian Kendala & Gejala</span>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                    {{ $laporan->deskripsi }}
                </div>

                <!-- Attached Photo if exists -->
                @if($laporan->foto_kerusakan)
                    <div class="pt-3 border-t border-slate-200">
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            <i class="fa-solid fa-camera mr-1 text-slate-500"></i> Lampiran Foto Bukti Kerusakan:
                        </label>
                        <div class="rounded-lg overflow-hidden border border-slate-200 bg-slate-50 max-h-96 flex items-center justify-center relative group">
                            <img src="{{ asset('storage/' . $laporan->foto_kerusakan) }}" alt="Foto Kerusakan" class="object-contain w-full max-h-96">
                            <a href="{{ asset('storage/' . $laporan->foto_kerusakan) }}" target="_blank" class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs font-semibold transition">
                                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Buka Gambar Penuh
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Technician Action / Resolution Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-700 text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-screwdriver-wrench text-blue-600"></i>
                        <span>Tindakan Teknisi & Solusi</span>
                    </div>
                    @if($laporan->tanggal_selesai)
                        <span class="text-xs text-emerald-600 font-medium">
                            <i class="fa-solid fa-clock-rotate-left mr-1"></i> Diselesaikan {{ $laporan->tanggal_selesai->diffForHumans() }}
                        </span>
                    @endif
                </div>

                @if($laporan->catatan_petugas || $laporan->nama_petugas)
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-3">
                        @if($laporan->nama_petugas)
                            <div class="flex items-center space-x-2 text-xs text-slate-700 font-semibold">
                                <i class="fa-solid fa-user-shield text-blue-600"></i>
                                <span>Petugas Penanggung Jawab:</span>
                                <span class="text-slate-900 bg-white px-2 py-0.5 rounded border border-slate-200">{{ $laporan->nama_petugas }}</span>
                            </div>
                        @endif

                        @if($laporan->catatan_petugas)
                            <div class="text-sm text-slate-800 leading-relaxed whitespace-pre-line border-t border-slate-200 pt-2">
                                {{ $laporan->catatan_petugas }}
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-6 rounded-lg bg-slate-50 border border-dashed border-slate-200 text-center">
                        <i class="fa-solid fa-clock text-slate-400 text-xl mb-1.5"></i>
                        <p class="text-xs text-slate-600 font-medium">Belum ada catatan tindakan perbaikan dari teknisi.</p>
                        @auth
                            <p class="text-[11px] text-slate-400 mt-0.5">Gunakan formulir di sebelah kanan untuk memperbarui status.</p>
                        @else
                            <p class="text-[11px] text-slate-400 mt-0.5">Laporan sedang menunggu peninjauan oleh teknisi laboratorium.</p>
                        @endauth
                    </div>
                @endif
            </div>

        </div>

        <!-- Right 1 Col: Reporter Profile & Fast Status Switcher -->
        <div class="space-y-5">

            <!-- Reporter Profile Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 shadow-sm">
                <div class="flex items-center space-x-2 text-slate-700 text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-user-circle text-blue-600"></i>
                    <span>Informasi Pelapor</span>
                </div>

                <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 font-bold flex items-center justify-center">
                        {{ strtoupper(substr($laporan->nama_pelapor, 0, 2)) }}
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">{{ $laporan->nama_pelapor }}</div>
                        <div class="text-xs text-slate-500">
                            @auth
                                {{ $laporan->nim_nip ? 'NIM/NIP: ' . $laporan->nim_nip : 'Pengguna Lab' }}
                            @else
                                Pengguna Lab
                            @endauth
                        </div>
                    </div>
                </div>

                @auth
                    @if($laporan->kontak)
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kontak WhatsApp / HP</label>
                            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                <span class="text-xs text-slate-700 font-medium">{{ $laporan->kontak }}</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $laporan->kontak) }}" target="_blank" class="px-2.5 py-1 rounded bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-medium transition inline-flex items-center">
                                    <i class="fa-brands fa-whatsapp mr-1"></i> Chat
                                </a>
                            </div>
                        </div>
                    @endif
                @endauth

                <div class="text-xs text-slate-600 space-y-1.5 pt-1">
                    <div class="flex justify-between">
                        <span>Ruang Lab:</span>
                        <span class="font-medium text-slate-800">{{ $laporan->nama_lab }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Nomor Perangkat:</span>
                        <span class="font-semibold text-slate-800">{{ $laporan->nomor_perangkat }}</span>
                    </div>
                </div>
            </div>

            @auth
                <!-- Fast Status Update Card -->
                <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 shadow-sm">
                    <div class="flex items-center space-x-2 text-slate-700 text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-pen-nib text-blue-600"></i>
                        <span>Perbarui Status (Teknisi)</span>
                    </div>

                    <form action="{{ route('laporan.updateStatus', $laporan) }}" method="POST" class="space-y-3.5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Ubah Status</label>
                            <select name="status" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 font-medium">
                                @foreach($statusList as $sKey => $sVal)
                                    <option value="{{ $sKey }}" {{ $laporan->status === $sKey ? 'selected' : '' }}>
                                        {{ $sVal }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Petugas / Teknisi</label>
                            <input type="text" name="nama_petugas" value="{{ old('nama_petugas', $laporan->nama_petugas ?: auth()->user()->name) }}" placeholder="Nama teknisi penanggung jawab" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tindakan / Solusi</label>
                            <textarea name="catatan_petugas" rows="3" placeholder="Tuliskan tindakan perbaikan..." class="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">{{ old('catatan_petugas', $laporan->catatan_petugas) }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Status Baru
                        </button>
                    </form>
                </div>

                <!-- Danger Zone (Delete) -->
                <div class="bg-rose-50/50 rounded-xl border border-rose-200 p-4">
                    <div class="text-xs font-bold text-rose-700 uppercase tracking-wider mb-1">Hapus Laporan</div>
                    <p class="text-xs text-slate-500 mb-3">Tindakan ini permanen dan akan menghapus berkas lampiran jika ada.</p>
                    <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket laporan ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-lg text-xs font-medium text-rose-600 hover:text-white hover:bg-rose-600 bg-white border border-rose-300 transition">
                            <i class="fa-solid fa-trash-can mr-1.5"></i> Hapus Laporan Ini
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-slate-50 rounded-xl border border-slate-200 p-5 space-y-3 text-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 mx-auto flex items-center justify-center">
                        <i class="fa-solid fa-user-shield text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Area Teknisi / Admin</h3>
                        <p class="text-xs text-slate-500 mt-1">Masuk sebagai teknisi untuk memperbarui status, mengedit, atau menghapus tiket ini.</p>
                    </div>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 transition">
                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Login Teknisi
                    </a>
                </div>
            @endauth

        </div>

    </div>

</div>
@endsection
