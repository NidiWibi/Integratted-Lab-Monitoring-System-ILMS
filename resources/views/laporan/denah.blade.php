{{-- [Anggota 1 | dev-anggota1] Task: Visualisasi denah meja lab PC-01 s/d PC-30, indikator warna status, modal detail PC --}}
@extends('layouts.app')

@section('title', 'Denah Meja Lab - ' . $selectedLab)

@section('content')
<div class="space-y-6">

    <!-- Header & Breadcrumb -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-blue-600 text-xs font-semibold uppercase tracking-wider mb-1">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Tata Letak Perangkat</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Denah Tata Letak Meja Komputer
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Visualisasi kondisi fisik tiap unit PC di laboratorium. Klik salah satu meja untuk melihat rincian atau melaporkan kerusakan.
            </p>
        </div>

        <!-- Room Switcher Dropdown & Actions -->
        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 sm:gap-3 w-full lg:w-auto">
            <form method="GET" action="{{ route('laporan.denah') }}" class="flex items-center w-full sm:w-auto">
                <select name="lab" onchange="this.form.submit()" class="w-full sm:w-auto bg-white border border-slate-300 text-slate-800 text-xs sm:text-sm font-medium rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 shadow-sm">
                    @foreach($labs as $labItem)
                        <option value="{{ $labItem }}" {{ $selectedLab === $labItem ? 'selected' : '' }}>
                            {{ $labItem }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('laporan.index', ['lab' => $selectedLab]) }}" class="px-3.5 py-2 rounded-lg text-xs sm:text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 shadow-sm transition inline-flex items-center justify-center">
                <i class="fa-solid fa-table-list mr-1.5 text-slate-500"></i> Mode Tabel
            </a>
        </div>
    </div>

    <!-- Quick Lab Selection Tabs -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-1">
        @foreach($labs as $l)
            <a href="{{ route('laporan.denah', ['lab' => $l]) }}" class="px-3.5 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition {{ $selectedLab === $l ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-slate-200' }}">
                <i class="fa-solid fa-door-closed mr-1.5 {{ $selectedLab === $l ? 'text-white' : 'text-slate-400' }}"></i>
                {{ $l }}
            </a>
        @endforeach
    </div>

    <!-- Statistics Summary Bar for Selected Lab -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <!-- Total PC -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-desktop"></i>
            </div>
            <div>
                <div class="text-[11px] text-slate-500 font-medium">Total PC</div>
                <div class="text-lg sm:text-xl font-bold text-slate-900">{{ $counts['total'] }} Unit</div>
            </div>
        </div>

        <!-- Normal -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="text-[11px] text-slate-500 font-medium">Normal</div>
                <div class="text-lg sm:text-xl font-bold text-emerald-700">{{ $counts['normal'] }} Unit</div>
            </div>
        </div>

        <!-- Rusak (Menunggu) -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div class="text-[11px] text-slate-500 font-medium">Rusak (Pending)</div>
                <div class="text-lg sm:text-xl font-bold text-rose-700">{{ $counts['rusak'] }} Unit</div>
            </div>
        </div>

        <!-- Sedang Diperbaiki -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
            <div>
                <div class="text-[11px] text-slate-500 font-medium">Diperbaiki</div>
                <div class="text-lg sm:text-xl font-bold text-blue-700">{{ $counts['proses'] }} Unit</div>
            </div>
        </div>

        <!-- Sudah Diperbaiki -->
        <div class="bg-white p-3.5 sm:p-4 rounded-xl border border-slate-200 shadow-sm flex items-center space-x-3 col-span-2 sm:col-span-1">
            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <div>
                <div class="text-[11px] text-slate-500 font-medium">Selesai</div>
                <div class="text-lg sm:text-xl font-bold text-emerald-700">{{ $counts['selesai'] }} Unit</div>
            </div>
        </div>
    </div>

    <!-- Color Legend Bar -->
    <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex items-center space-x-2 font-semibold text-slate-700">
            <i class="fa-solid fa-palette text-blue-600"></i>
            <span>Keterangan Status Meja:</span>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <!-- Normal -->
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-white border border-slate-300"></span>
                <span class="text-slate-600 font-medium">Normal / Siap Pakai</span>
            </div>

            <!-- Rusak -->
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-rose-100 border border-rose-300"></span>
                <span class="text-rose-700 font-semibold">Rusak (Menunggu)</span>
            </div>

            <!-- Sedang Diperbaiki -->
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-blue-100 border border-blue-300"></span>
                <span class="text-blue-700 font-semibold">Sedang Diperbaiki</span>
            </div>

            <!-- Sudah Diperbaiki -->
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-emerald-100 border border-emerald-300"></span>
                <span class="text-emerald-700 font-semibold">Selesai Diperbaiki</span>
            </div>
        </div>
    </div>

    <!-- Floor Plan Map Container -->
    <div class="bg-white p-5 sm:p-7 rounded-xl border border-slate-200 shadow-sm space-y-6">

        <!-- Front Stage / Teacher Desk & Projector -->
        <div class="max-w-4xl mx-auto space-y-3">
            <div class="text-center">
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                    <i class="fa-solid fa-arrow-down mr-1 text-slate-400"></i> Bagian Depan Ruang Lab (Papan Tulis / Proyektor)
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <!-- AC Unit 1 -->
                <div class="md:col-span-2">
                    <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 text-center">
                        <i class="fa-solid fa-snowflake text-blue-500 text-sm mb-1"></i>
                        <div class="text-xs font-semibold text-slate-700">AC Depan</div>
                        <div class="text-[10px] text-slate-500">Normal</div>
                    </div>
                </div>

                <!-- Whiteboard & Teacher Podium -->
                <div class="md:col-span-8 p-3.5 rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 text-center">
                    <div class="flex flex-col sm:flex-row items-center justify-around gap-3">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-person-chalkboard text-lg text-blue-600"></i>
                            <div class="text-left">
                                <div class="text-xs font-bold text-slate-800">Meja Dosen / Instruktur</div>
                                <div class="text-[11px] text-slate-500">Komputer Master</div>
                            </div>
                        </div>

                        <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-video text-base text-slate-600"></i>
                            <div class="text-left">
                                <div class="text-xs font-bold text-slate-800">Layar Proyektor</div>
                                <div class="text-[11px] text-slate-500">Fasilitas Presentasi</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Network Rack / Switch -->
                <div class="md:col-span-2">
                    <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 text-center">
                        <i class="fa-solid fa-server text-blue-500 text-sm mb-1"></i>
                        <div class="text-xs font-semibold text-slate-700">Rack Jaringan</div>
                        <div class="text-[10px] text-emerald-600 font-medium">Online</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dividing Line for Aisle -->
        <div class="border-t border-slate-200 pt-5">
            <div class="flex items-center justify-between text-xs text-slate-500 mb-3 px-1">
                <span class="font-semibold text-slate-700 uppercase tracking-wider">Area Meja Mahasiswa (30 Unit)</span>
                <span class="text-[11px]"><i class="fa-solid fa-hand-pointer mr-1 text-blue-500"></i> Klik meja PC untuk detail</span>
            </div>

            <!-- Desks Grid (5 Rows x 6 Desks per row) -->
            <div class="space-y-3">
                @for($row = 0; $row < 5; $row++)
                    <div class="bg-slate-50/70 p-3 sm:p-3.5 rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between mb-2 px-1">
                            <span class="text-[11px] font-bold text-slate-600">
                                Baris {{ $row + 1 }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                PC-{{ str_pad((string)($row * 6 + 1), 2, '0', STR_PAD_LEFT) }} s/d PC-{{ str_pad((string)($row * 6 + 6), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-3">
                            @for($col = 1; $col <= 6; $col++)
                                @php
                                    $pcIndex = ($row * 6) + $col;
                                    $pcCode = 'PC-' . str_pad((string) $pcIndex, 2, '0', STR_PAD_LEFT);
                                    $data = $pcData[$pcCode] ?? [
                                        'code' => $pcCode,
                                        'status' => 'normal',
                                        'label' => 'Normal',
                                        'report' => null
                                    ];
                                    $status = $data['status'];
                                    $rep = $data['report'];
                                @endphp

                                <!-- Desk / PC Card -->
                                <div 
                                    onclick="showPcDetail('{{ $pcCode }}', '{{ $status }}', '{{ $data['label'] }}', '{{ $rep ? $rep->kode_laporan : '' }}', '{{ $rep ? addslashes($rep->nama_pelapor) : '' }}', '{{ $rep ? addslashes($rep->deskripsi) : '' }}', '{{ $rep ? addslashes($rep->catatan_petugas ?? '') : '' }}', '{{ $rep ? $rep->id : '' }}', '{{ $selectedLab }}')"
                                    class="cursor-pointer transition-all rounded-lg p-2.5 sm:p-3 border text-left flex flex-col justify-between min-h-[96px] relative group shadow-2xs hover:shadow-sm
                                        @if($status === 'rusak')
                                            border-rose-300 bg-rose-50/80 hover:bg-rose-100/70 text-rose-900
                                        @elseif($status === 'proses')
                                            border-blue-300 bg-blue-50/80 hover:bg-blue-100/70 text-blue-900
                                        @elseif($status === 'selesai')
                                            border-emerald-300 bg-emerald-50/80 hover:bg-emerald-100/70 text-emerald-900
                                        @else
                                            border-slate-200 bg-white hover:border-blue-300 hover:bg-slate-50 text-slate-700
                                        @endif
                                    "
                                >
                                    <!-- Top row: Code & Indicator -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold tracking-tight">
                                            {{ $pcCode }}
                                        </span>

                                        @if($status === 'rusak')
                                            <span class="w-2 h-2 rounded-full bg-rose-500" title="Rusak"></span>
                                        @elseif($status === 'proses')
                                            <span class="w-2 h-2 rounded-full bg-blue-500" title="Diproses"></span>
                                        @elseif($status === 'selesai')
                                            <span class="w-2 h-2 rounded-full bg-emerald-500" title="Selesai"></span>
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-slate-300" title="Normal"></span>
                                        @endif
                                    </div>

                                    <!-- PC Monitor Graphic -->
                                    <div class="my-1.5 flex items-center justify-center">
                                        <div class="text-xl 
                                            @if($status === 'rusak')
                                                text-rose-500
                                            @elseif($status === 'proses')
                                                text-blue-500
                                            @elseif($status === 'selesai')
                                                text-emerald-500
                                            @else
                                                text-slate-400 group-hover:text-slate-600
                                            @endif
                                        ">
                                            <i class="fa-solid fa-desktop"></i>
                                        </div>
                                    </div>

                                    <!-- Bottom Status Label -->
                                    <div class="text-center">
                                        @if($status === 'rusak')
                                            <span class="block text-[10px] font-bold text-rose-700 truncate">
                                                RUSAK
                                            </span>
                                        @elseif($status === 'proses')
                                            <span class="block text-[10px] font-bold text-blue-700 truncate">
                                                DIPERBAIKI
                                            </span>
                                        @elseif($status === 'selesai')
                                            <span class="block text-[10px] font-bold text-emerald-700 truncate">
                                                SELESAI
                                            </span>
                                        @else
                                            <span class="block text-[10px] font-medium text-slate-500 truncate">
                                                Normal
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                @endfor
            </div>

        </div>

        <!-- Rear Section (Back of Lab / Door & Storage) -->
        <div class="border-t border-slate-200 pt-4 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
            <div class="flex items-center space-x-1.5">
                <i class="fa-solid fa-door-open text-slate-400"></i>
                <span>Pintu Masuk Ruang Lab</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <i class="fa-solid fa-snowflake text-blue-500"></i>
                <span>AC Belakang</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <i class="fa-solid fa-fire-extinguisher text-rose-500"></i>
                <span>APAR</span>
            </div>
        </div>

    </div>

</div>

<!-- Interactive PC Detail Modal -->
<div id="pcDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeModal('pcDetailModal')"></div>

        <!-- Modal Dialog -->
        <div class="relative w-full max-w-lg bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-xl transform transition-all max-h-[90vh] overflow-y-auto">
            
            <!-- Header -->
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div id="modalIconContainer" class="w-9 h-9 rounded-lg flex items-center justify-center text-sm font-bold bg-slate-100 text-slate-600">
                        <i id="modalIcon" class="fa-solid fa-desktop"></i>
                    </div>
                    <div>
                        <h3 id="modalPcTitle" class="text-base font-bold text-slate-800">PC-01</h3>
                        <p id="modalLabSubtitle" class="text-xs text-slate-500">{{ $selectedLab }}</p>
                    </div>
                </div>
                <button type="button" onclick="closeModal('pcDetailModal')" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-5 space-y-4">
                
                <!-- Status Badge -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="text-xs text-slate-500 font-medium">Status Perangkat:</span>
                    <span id="modalStatusBadge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold">
                        Normal
                    </span>
                </div>

                <!-- If Damaged / Has Report -->
                <div id="modalReportInfo" class="space-y-3">
                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 mb-1">Nomor Tiket:</div>
                        <div id="modalTicketCode" class="text-xs font-bold text-blue-600">#LAB-...</div>
                    </div>

                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 mb-1">Pelapor:</div>
                        <div id="modalReporter" class="text-xs font-medium text-slate-800">-</div>
                    </div>

                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 mb-1">Deskripsi Kerusakan:</div>
                        <div id="modalDescription" class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line">
                            -
                        </div>
                    </div>

                    <div id="modalTechnicianSection" class="hidden">
                        <div class="text-[11px] font-semibold text-blue-700 mb-1">Catatan Tindakan Teknisi:</div>
                        <div id="modalTechnicianNote" class="p-3 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-900 leading-relaxed whitespace-pre-line">
                            -
                        </div>
                    </div>
                </div>

                <!-- If Normal -->
                <div id="modalNormalInfo" class="hidden py-4 text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-lg">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="text-sm font-bold text-slate-800">Kondisi Komputer Baik</div>
                    <p class="text-xs text-slate-500 max-w-xs mx-auto">
                        Tidak ada laporan kerusakan aktif untuk unit ini. Perangkat berfungsi dengan normal.
                    </p>
                </div>

            </div>

            <!-- Footer Actions -->
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50 flex flex-wrap items-center justify-end gap-2">
                <button type="button" onclick="closeModal('pcDetailModal')" class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-300 transition">
                    Tutup
                </button>

                <!-- Action Button 1: View Full Report -->
                <a id="modalBtnDetail" href="#" class="hidden px-3.5 py-1.5 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
                    <i class="fa-solid fa-eye mr-1"></i> Buka Tiket
                </a>

                <!-- Action Button 2: Report an Issue on this PC -->
                <button id="modalBtnReportThis" onclick="reportThisPc()" type="button" class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 transition">
                    <i class="fa-solid fa-plus mr-1"></i> Laporkan Kerusakan PC Ini
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Quick Report Modal (Pre-fillable) -->
<div id="quickReportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <div class="fixed inset-0 bg-slate-900/50 transition-opacity" onclick="closeModal('quickReportModal')"></div>

        <div class="relative w-full max-w-xl bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-xl transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Lapor Kerusakan Lab</h3>
                        <p class="text-xs text-slate-500">Isi formulir singkat untuk penanganan teknisi.</p>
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
                        <input type="text" name="nama_pelapor" required placeholder="Nama Anda" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIM / NIP</label>
                        <input type="text" name="nim_nip" placeholder="Nomor Induk" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                        <input type="text" name="kontak" placeholder="08xxxxxxxxxx" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ruang Laboratorium <span class="text-rose-500">*</span></label>
                        <select name="nama_lab" id="qrLabSelect" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                            @foreach($labs as $l)
                                <option value="{{ $l }}" {{ $selectedLab === $l ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. PC / Perangkat <span class="text-rose-500">*</span></label>
                        <select name="nomor_perangkat" id="qrDeviceInput" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 font-medium">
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Urgensi <span class="text-rose-500">*</span></label>
                        <select name="tingkat_urgensi" required class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
                            @foreach($urgensiList as $uKey => $uVal)
                                <option value="{{ $uKey }}" {{ $uKey === 'sedang' ? 'selected' : '' }}>{{ $uVal }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kerusakan <span class="text-rose-500">*</span></label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan secara detail kendala yang terjadi..." class="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"></textarea>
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

@endsection

@section('scripts')
<script>
    let currentSelectedPc = '';
    let currentSelectedLab = '{{ $selectedLab }}';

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

    function showPcDetail(pcCode, status, label, ticketCode, reporter, description, techNote, reportId, labName) {
        currentSelectedPc = pcCode;
        currentSelectedLab = labName;

        document.getElementById('modalPcTitle').innerText = pcCode;
        document.getElementById('modalLabSubtitle').innerText = labName;

        const badge = document.getElementById('modalStatusBadge');
        const iconContainer = document.getElementById('modalIconContainer');
        const icon = document.getElementById('modalIcon');
        const reportInfo = document.getElementById('modalReportInfo');
        const normalInfo = document.getElementById('modalNormalInfo');
        const btnDetail = document.getElementById('modalBtnDetail');
        const btnReportThis = document.getElementById('modalBtnReportThis');
        const techSection = document.getElementById('modalTechnicianSection');

        if (status === 'rusak') {
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200';
            badge.innerText = 'Rusak / Menunggu Respon';
            iconContainer.className = 'w-9 h-9 rounded-lg flex items-center justify-center text-sm font-bold bg-rose-100 text-rose-600';
            icon.className = 'fa-solid fa-triangle-exclamation';

            reportInfo.classList.remove('hidden');
            normalInfo.classList.add('hidden');
            btnDetail.classList.remove('hidden');
            btnDetail.href = `/laporan/${reportId}`;
        } else if (status === 'proses') {
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200';
            badge.innerText = 'Sedang Diperbaiki';
            iconContainer.className = 'w-9 h-9 rounded-lg flex items-center justify-center text-sm font-bold bg-blue-100 text-blue-600';
            icon.className = 'fa-solid fa-screwdriver-wrench';

            reportInfo.classList.remove('hidden');
            normalInfo.classList.add('hidden');
            btnDetail.classList.remove('hidden');
            btnDetail.href = `/laporan/${reportId}`;
        } else if (status === 'selesai') {
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
            badge.innerText = 'Sudah Diperbaiki';
            iconContainer.className = 'w-9 h-9 rounded-lg flex items-center justify-center text-sm font-bold bg-emerald-100 text-emerald-600';
            icon.className = 'fa-solid fa-check';

            reportInfo.classList.remove('hidden');
            normalInfo.classList.add('hidden');
            btnDetail.classList.remove('hidden');
            btnDetail.href = `/laporan/${reportId}`;
        } else {
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200';
            badge.innerText = 'Normal / Siap Pakai';
            iconContainer.className = 'w-9 h-9 rounded-lg flex items-center justify-center text-sm font-bold bg-slate-100 text-slate-600';
            icon.className = 'fa-solid fa-desktop';

            reportInfo.classList.add('hidden');
            normalInfo.classList.remove('hidden');
            btnDetail.classList.add('hidden');
        }

        if (ticketCode) {
            document.getElementById('modalTicketCode').innerText = `#${ticketCode}`;
            document.getElementById('modalReporter').innerText = reporter || 'Pengguna Lab';
            document.getElementById('modalDescription').innerText = description || '-';

            if (techNote) {
                techSection.classList.remove('hidden');
                document.getElementById('modalTechnicianNote').innerText = techNote;
            } else {
                techSection.classList.add('hidden');
            }
        }

        openModal('pcDetailModal');
    }

    function reportThisPc() {
        closeModal('pcDetailModal');
        document.getElementById('qrDeviceInput').value = currentSelectedPc;
        document.getElementById('qrLabSelect').value = currentSelectedLab;
        openModal('quickReportModal');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal('pcDetailModal');
            closeModal('quickReportModal');
        }
    });
</script>
@endsection
