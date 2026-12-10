{{-- [Anggota 1 | dev-anggota1] Task: Dashboard KPI, panel filter responsif, tampilan kartu HP & tabel iPad/Laptop, modal cepat --}}
@extends('layouts.app')

@section('title', 'Daftar Laporan Kerusakan')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Bar -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-blue-600 text-xs font-semibold uppercase tracking-wider mb-1">
                <i class="fa-solid fa-desktop"></i>
                <span>Laboratorium Komputer</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Pencatatan & Monitoring Kerusakan Lab
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola dan pantau status penanganan kendala komputer dan fasilitas laboratorium.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
            <a href="{{ route('laporan.denah') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg font-medium text-xs sm:text-sm text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 shadow-sm transition">
                <i class="fa-solid fa-grip mr-2 text-slate-500"></i> Denah PC
            </a>
            <button onclick="openModal('quickReportModal')" class="inline-flex items-center px-4 py-2 rounded-lg font-medium text-xs sm:text-sm text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition">
                <i class="fa-solid fa-plus mr-2"></i> Lapor Cepat
            </button>
            @auth
                <a href="{{ route('laporan.print', request()->query()) }}" target="_blank" class="inline-flex items-center px-3.5 py-2 rounded-lg font-medium text-xs sm:text-sm text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 shadow-sm transition">
                    <i class="fa-solid fa-print mr-2 text-slate-500"></i> Cetak Rekap
                </a>
            @endauth
        </div>
    </div>

    <!-- Metrics KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <!-- Total -->
        <a href="{{ route('laporan.index') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-medium">Total Laporan</span>
                <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-slate-900">{{ $metrics['total'] }}</span>
                <span class="text-xs text-slate-500">data</span>
            </div>
        </a>

        <!-- Menunggu -->
        <a href="{{ route('laporan.index', ['status' => 'menunggu']) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-amber-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-amber-600 mb-2">
                <span class="text-xs font-medium">Menunggu</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-amber-700">{{ $metrics['menunggu'] }}</span>
                <span class="text-xs text-amber-600">tiket</span>
            </div>
        </a>

        <!-- Proses -->
        <a href="{{ route('laporan.index', ['status' => 'proses']) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-blue-600 mb-2">
                <span class="text-xs font-medium">Diperbaiki</span>
                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-blue-700">{{ $metrics['proses'] }}</span>
                <span class="text-xs text-blue-600">tiket</span>
            </div>
        </a>

        <!-- Selesai -->
        <a href="{{ route('laporan.index', ['status' => 'selesai']) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-emerald-600 mb-2">
                <span class="text-xs font-medium">Selesai</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-emerald-700">{{ $metrics['selesai'] }}</span>
                <span class="text-xs text-emerald-600">tiket</span>
            </div>
        </a>

        <!-- Ditolak -->
        <a href="{{ route('laporan.index', ['status' => 'ditolak']) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-medium">Ditolak</span>
                <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-slate-700">{{ $metrics['ditolak'] }}</span>
                <span class="text-xs text-slate-500">tiket</span>
            </div>
        </a>

        <!-- Urgent/Kritis -->
        <a href="{{ route('laporan.index', ['urgensi' => 'tinggi']) }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-rose-300 flex flex-col justify-between transition group">
            <div class="flex items-center justify-between text-rose-600 mb-2">
                <span class="text-xs font-medium">Prioritas Tinggi</span>
                <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="flex items-baseline space-x-1.5">
                <span class="text-2xl font-bold text-rose-700">{{ $metrics['urgent'] }}</span>
                <span class="text-xs text-rose-600">aktif</span>
            </div>
        </a>
    </div>

    <!-- Filter & Search Control Panel -->
    <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            
            <!-- Search Query -->
            <div class="sm:col-span-2 lg:col-span-3">
                <label for="search" class="block text-xs font-semibold text-slate-600 mb-1.5">
                    <i class="fa-solid fa-magnifying-glass mr-1 text-slate-400"></i> Cari Laporan
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="search" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Kode tiket, PC, pelapor, atau lab..."
                        class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition"
                    >
                    @if(request('search'))
                        <a href="{{ route('laporan.index', request()->except('search')) }}" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 text-xs">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Status Filter -->
            <div class="lg:col-span-2">
                <label for="status" class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Status
                </label>
                <select name="status" id="status" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                    <option value="all">Semua Status</option>
                    @foreach($statusList as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Lab Filter -->
            <div class="lg:col-span-3">
                <label for="lab" class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Laboratorium
                </label>
                <select name="lab" id="lab" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                    <option value="all">Semua Ruangan Lab</option>
                    @foreach($labs as $labItem)
                        <option value="{{ $labItem }}" {{ request('lab') === $labItem ? 'selected' : '' }}>{{ $labItem }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Kategori Filter -->
            <div class="lg:col-span-2">
                <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Kategori
                </label>
                <select name="kategori" id="kategori" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                    <option value="all">Semua Kategori</option>
                    @foreach($kategoriList as $key => $label)
                        <option value="{{ $key }}" {{ request('kategori') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="sm:col-span-2 lg:col-span-2 flex space-x-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-2 px-3 text-sm font-medium transition flex items-center justify-center shadow-sm" title="Terapkan Filter">
                    <i class="fa-solid fa-filter mr-1.5 lg:mr-1"></i>
                    <span>Filter</span>
                </button>
                @if(request()->anyFilled(['search', 'status', 'lab', 'kategori', 'urgensi']))
                    <a href="{{ route('laporan.index') }}" title="Reset Filter" class="bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg py-2 px-3 text-sm font-medium transition flex items-center justify-center border border-slate-300">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Reports Data Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50">
            <div class="flex items-center space-x-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                <h2 class="font-bold text-sm sm:text-base text-slate-800">Daftar Laporan Kerusakan</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-xs font-medium">
                    {{ $laporans->total() }} Data
                </span>
            </div>
            
            <div class="text-xs text-slate-500">
                Halaman {{ $laporans->currentPage() }} dari {{ $laporans->lastPage() }}
            </div>
        </div>

        @if($laporans->isEmpty())
            <div class="text-center py-14 px-4">
                <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Tidak Ada Data Laporan</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    Tidak ditemukan laporan yang sesuai dengan filter pencarian.
                </p>
                <button onclick="openModal('quickReportModal')" class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
                    <i class="fa-solid fa-plus mr-1.5"></i> Buat Laporan Baru
                </button>
            </div>
        @else
            <!-- Mobile Card View (HP) -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($laporans as $item)
                    <div class="p-4 space-y-3 hover:bg-slate-50/70 transition-colors">
                        <!-- Top Row: Ticket Code + Status -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center flex-wrap gap-1.5">
                                    <a href="{{ route('laporan.show', $item) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                        #{{ $item->kode_laporan }}
                                    </a>
                                    @if($item->foto_kerusakan)
                                        <span title="Ada Foto Lampiran" class="text-slate-400">
                                            <i class="fa-solid fa-image text-xs"></i>
                                        </span>
                                    @endif
                                    @if($item->tingkat_urgensi === 'tinggi')
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 text-rose-700 border border-rose-200">Tinggi</span>
                                    @elseif($item->tingkat_urgensi === 'sedang')
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Sedang</span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">Rendah</span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-center flex-wrap gap-1.5 text-xs">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-semibold border border-slate-200">
                                        {{ $item->nomor_perangkat }}
                                    </span>
                                    <span class="text-slate-600 font-medium truncate">{{ $item->nama_lab }}</span>
                                </div>
                            </div>

                            <div class="flex-shrink-0">
                                @if($item->status === 'menunggu')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1"></span> Menunggu
                                    </span>
                                @elseif($item->status === 'proses')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-800 border border-blue-200">
                                        <i class="fa-solid fa-gear mr-1 text-blue-600 text-[10px]"></i> Diperbaiki
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <i class="fa-solid fa-check mr-1 text-emerald-600 text-[10px]"></i> Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                        <i class="fa-solid fa-xmark mr-1 text-slate-500 text-[10px]"></i> Ditolak
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>

                        <!-- Reporter & Timestamp -->
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 pt-1">
                            <div class="flex items-center flex-wrap gap-x-2 gap-y-1">
                                <span class="font-semibold text-slate-700">{{ $item->nama_pelapor }}</span>
                                @auth
                                    @if($item->nim_nip)
                                        <span>({{ $item->nim_nip }})</span>
                                    @endif
                                    @if($item->kontak)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->kontak) }}" target="_blank" class="text-emerald-600 hover:underline inline-flex items-center">
                                            <i class="fa-brands fa-whatsapp mr-0.5"></i> WA
                                        </a>
                                    @endif
                                @endauth
                            </div>
                            <span>{{ $item->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Action Row -->
                        <div class="flex items-center justify-end gap-1.5 pt-2 border-t border-slate-100">
                            @auth
                                <button
                                    onclick="openQuickStatusModal('{{ $item->id }}', '{{ $item->kode_laporan }}', '{{ $item->nomor_perangkat }}', '{{ $item->status }}', '{{ addslashes($item->nama_petugas ?? '') }}', '{{ addslashes($item->catatan_petugas ?? '') }}')"
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-600 hover:text-blue-600 border border-slate-200 text-xs font-medium transition inline-flex items-center"
                                >
                                    <i class="fa-solid fa-wrench mr-1 text-[11px]"></i> Status
                                </button>
                            @endauth

                            <a
                                href="{{ route('laporan.show', $item) }}"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium transition inline-flex items-center"
                            >
                                <i class="fa-solid fa-eye mr-1 text-[11px]"></i> Detail
                            </a>

                            @auth
                                <a
                                    href="{{ route('laporan.edit', $item) }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-600 hover:text-amber-600 border border-slate-200 text-xs font-medium transition inline-flex items-center"
                                >
                                    <i class="fa-solid fa-pen-to-square mr-1 text-[11px]"></i> Edit
                                </a>

                                <form action="{{ route('laporan.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan {{ $item->kode_laporan }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        title="Hapus Laporan"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 text-xs font-medium transition"
                                    >
                                        <i class="fa-solid fa-trash-can text-[11px]"></i>
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tablet & Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase tracking-wider">
                            <th class="py-3 px-4 lg:px-6">Kode Tiket</th>
                            <th class="py-3 px-3 lg:px-4">Perangkat & Lab</th>
                            <th class="py-3 px-3 lg:px-4">Pelapor</th>
                            <th class="py-3 px-3 lg:px-4">Kategori & Urgensi</th>
                            <th class="py-3 px-3 lg:px-4">Status</th>
                            <th class="py-3 px-3 lg:px-4 hidden lg:table-cell">Waktu</th>
                            <th class="py-3 px-4 lg:px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @foreach($laporans as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                
                                <!-- Kode Tiket -->
                                <td class="py-3.5 px-4 lg:px-6 whitespace-nowrap">
                                    <div class="flex items-center space-x-1.5">
                                        <a href="{{ route('laporan.show', $item) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                            #{{ $item->kode_laporan }}
                                        </a>
                                        @if($item->foto_kerusakan)
                                            <span title="Ada Foto Lampiran" class="text-slate-400">
                                                <i class="fa-solid fa-image text-xs"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-1 max-w-[160px] lg:max-w-[180px]">
                                        {{ Str::limit($item->deskripsi, 35) }}
                                    </div>
                                </td>

                                <!-- Perangkat & Lab -->
                                <td class="py-3.5 px-3 lg:px-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-semibold text-xs border border-slate-200">
                                            {{ $item->nomor_perangkat }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-600 font-medium mt-1">
                                        {{ $item->nama_lab }}
                                    </div>
                                </td>

                                <!-- Pelapor -->
                                <td class="py-3.5 px-3 lg:px-4 whitespace-nowrap">
                                    <div class="text-xs font-semibold text-slate-800">
                                        {{ $item->nama_pelapor }}
                                    </div>
                                    @auth
                                        <div class="text-[11px] text-slate-500 flex items-center space-x-2 mt-0.5">
                                            @if($item->nim_nip)
                                                <span>NIM: {{ $item->nim_nip }}</span>
                                            @endif
                                            @if($item->kontak)
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->kontak) }}" target="_blank" class="text-emerald-600 hover:underline inline-flex items-center" title="Hubungi WhatsApp">
                                                    <i class="fa-brands fa-whatsapp ml-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                    @endauth
                                </td>

                                <!-- Kategori & Urgensi -->
                                <td class="py-3.5 px-3 lg:px-4 whitespace-nowrap">
                                    <div class="text-xs text-slate-700 font-medium">
                                        @if($item->kategori === 'hardware')
                                            <i class="fa-solid fa-microchip text-slate-500 mr-1 text-xs"></i> Hardware
                                        @elseif($item->kategori === 'software')
                                            <i class="fa-solid fa-code text-slate-500 mr-1 text-xs"></i> Software
                                        @elseif($item->kategori === 'jaringan')
                                            <i class="fa-solid fa-network-wired text-slate-500 mr-1 text-xs"></i> Jaringan
                                        @else
                                            <i class="fa-solid fa-plug text-slate-500 mr-1 text-xs"></i> Fasilitas
                                        @endif
                                    </div>
                                    <div class="mt-1">
                                        @if($item->tingkat_urgensi === 'tinggi')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                                Tinggi
                                            </span>
                                        @elseif($item->tingkat_urgensi === 'sedang')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                Sedang
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                Rendah
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Status Penanganan -->
                                <td class="py-3.5 px-3 lg:px-4 whitespace-nowrap">
                                    @if($item->status === 'menunggu')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                            Menunggu
                                        </span>
                                    @elseif($item->status === 'proses')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-800 border border-blue-200">
                                            <i class="fa-solid fa-gear mr-1 text-blue-600 text-[10px]"></i>
                                            Diperbaiki
                                        </span>
                                    @elseif($item->status === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <i class="fa-solid fa-check mr-1 text-emerald-600 text-[10px]"></i>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                            <i class="fa-solid fa-xmark mr-1 text-slate-500 text-[10px]"></i>
                                            Ditolak
                                        </span>
                                    @endif

                                    @if($item->nama_petugas)
                                        <div class="text-[10px] text-slate-500 mt-1 flex items-center">
                                            <i class="fa-solid fa-user-gear mr-1 text-[9px]"></i>
                                            {{ Str::limit($item->nama_petugas, 15) }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Waktu Lapor -->
                                <td class="py-3.5 px-3 lg:px-4 whitespace-nowrap text-xs text-slate-500 hidden lg:table-cell">
                                    <div class="font-medium text-slate-700">{{ $item->created_at->diffForHumans() }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4 lg:px-6 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end space-x-1.5">
                                        @auth
                                            <!-- Quick Status Modal Trigger -->
                                            <button 
                                                onclick="openQuickStatusModal('{{ $item->id }}', '{{ $item->kode_laporan }}', '{{ $item->nomor_perangkat }}', '{{ $item->status }}', '{{ addslashes($item->nama_petugas ?? '') }}', '{{ addslashes($item->catatan_petugas ?? '') }}')" 
                                                title="Ubah Status"
                                                class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-blue-50 text-slate-600 hover:text-blue-600 border border-slate-200 flex items-center justify-center transition"
                                            >
                                                <i class="fa-solid fa-wrench text-xs"></i>
                                            </button>
                                        @endauth

                                        <!-- Detail Button -->
                                        <a 
                                            href="{{ route('laporan.show', $item) }}" 
                                            title="Lihat Detail"
                                            class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 flex items-center justify-center transition"
                                        >
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>

                                        @auth
                                            <!-- Edit Button -->
                                            <a 
                                                href="{{ route('laporan.edit', $item) }}" 
                                                title="Edit Data"
                                                class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-amber-50 text-slate-600 hover:text-amber-600 border border-slate-200 flex items-center justify-center transition"
                                            >
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </a>

                                            <!-- Delete Button with Confirmation -->
                                            <form action="{{ route('laporan.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan {{ $item->kode_laporan }}?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button 
                                                    type="submit" 
                                                    title="Hapus Laporan" 
                                                    class="w-7 h-7 rounded-lg bg-slate-50 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 flex items-center justify-center transition"
                                                >
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        @endauth
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-4 sm:px-5 py-3 border-t border-slate-200 bg-slate-50 overflow-x-auto">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Quick Report Modal -->
<div id="quickReportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeModal('quickReportModal')"></div>

        <!-- Modal Dialog -->
        <div class="relative w-full max-w-xl bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-xl transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Lapor Kerusakan Baru</h3>
                        <p class="text-xs text-slate-500">Isi data laporan kendala fasilitas lab komputer.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('quickReportModal')" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelapor <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_pelapor" required placeholder="Contoh: Budi Santoso" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIM / NIP</label>
                        <input type="text" name="nim_nip" placeholder="Contoh: 2205011045" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                        <input type="text" name="kontak" placeholder="08xxxxxxxxxx" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Laboratorium <span class="text-rose-500">*</span></label>
                        <select name="nama_lab" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                            @foreach($labs as $l)
                                <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. PC / Perangkat <span class="text-rose-500">*</span></label>
                        <select name="nomor_perangkat" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 font-medium">
                            <option value="">-- Pilih PC --</option>
                            @foreach($perangkatList as $groupName => $devices)
                                <optgroup label="{{ $groupName }}">
                                    @foreach($devices as $device)
                                        <option value="{{ $device }}">{{ $device }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select name="kategori" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                            @foreach($kategoriList as $kKey => $kVal)
                                <option value="{{ $kKey }}">{{ $kVal }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Urgensi <span class="text-rose-500">*</span></label>
                        <select name="tingkat_urgensi" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                            @foreach($urgensiList as $uKey => $uVal)
                                <option value="{{ $uKey }}" {{ $uKey === 'sedang' ? 'selected' : '' }}>{{ $uVal }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kerusakan <span class="text-rose-500">*</span></label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan kendala atau gejala kerusakan yang terjadi..." class="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Bukti Kerusakan (Opsional)</label>
                    <input type="file" name="foto_kerusakan" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-medium file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModal('quickReportModal')" class="px-4 py-2 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@auth
<!-- Quick Status Update Modal (Technician Action) -->
<div id="quickStatusModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeModal('quickStatusModal')"></div>

        <div class="relative w-full max-w-lg bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-xl transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-screwdriver-wrench text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Ubah Status / Tindakan</h3>
                        <p class="text-xs text-slate-500" id="qsModalSubtitle">Tiket #LAB-...</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('quickStatusModal')" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="qsForm" method="POST" action="" class="p-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Penanganan <span class="text-rose-500">*</span></label>
                    <select name="status" id="qsStatus" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                        <option value="menunggu">Menunggu Tindakan</option>
                        <option value="proses">Sedang Diperbaiki (Proses)</option>
                        <option value="selesai">Selesai Diperbaiki</option>
                        <option value="ditolak">Ditolak / Batal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Petugas / Teknisi</label>
                    <input type="text" name="nama_petugas" id="qsPetugas" placeholder="Nama teknisi penanggung jawab" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tindakan / Solusi</label>
                    <textarea name="catatan_petugas" id="qsCatatan" rows="3" placeholder="Tuliskan tindakan yang telah dilakukan..." class="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModal('quickStatusModal')" class="px-4 py-2 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

@endsection

@section('scripts')
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    @auth
    function openQuickStatusModal(id, kode, perangkat, status, petugas, catatan) {
        const form = document.getElementById('qsForm');
        form.action = `/laporan/${id}/status`;

        document.getElementById('qsModalSubtitle').innerText = `${kode} • ${perangkat}`;
        document.getElementById('qsStatus').value = status;
        document.getElementById('qsPetugas').value = petugas || '{{ addslashes(auth()->user()->name) }}';
        document.getElementById('qsCatatan').value = catatan;

        openModal('quickStatusModal');
    }
    @endauth

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal('quickReportModal');
            closeModal('quickStatusModal');
        }
    });
</script>
@endsection
