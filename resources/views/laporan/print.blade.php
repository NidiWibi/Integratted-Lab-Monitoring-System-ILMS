<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Laporan Kerusakan Lab Komputer - {{ date('d-m-Y') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                font-size: 11pt;
            }
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-4 sm:p-8 font-sans antialiased">

    <!-- Floating Actions (hidden in print) -->
    <div class="no-print max-w-5xl mx-auto mb-6 flex items-center justify-between bg-white p-4 rounded-xl shadow-md border border-slate-200">
        <div class="flex items-center space-x-2">
            <a href="{{ route('laporan.index') }}" class="px-3.5 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition inline-flex items-center">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Dashboard
            </a>
            <span class="text-xs text-slate-500 hidden sm:inline">&bull; Format dokumen cetak / PDF</span>
        </div>
        <button onclick="window.print()" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow transition inline-flex items-center">
            <i class="fa-solid fa-print mr-1.5"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- Official Document Sheet -->
    <div class="max-w-5xl mx-auto bg-white p-8 sm:p-12 shadow-lg rounded-2xl border border-slate-200 print:shadow-none print:border-none print:p-0">
        
        <!-- Header Kop Surat -->
        <div class="border-b-2 border-slate-900 pb-4 mb-6 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-xl bg-slate-900 text-white flex items-center justify-center text-2xl font-black">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <h1 class="text-xl font-black tracking-tight uppercase text-slate-900">UPT LABORATORIUM KOMPUTER & TEKNOLOGI UMS</h1>
                    <p class="text-xs text-slate-600 font-medium">Sistem Pemantauan, Perawatan, & Pencatatan Kerusakan Perangkat Terpadu</p>
                    <p class="text-[11px] text-slate-500"> Jl. A. Yani No. 157, Pabelan, Kec. Kartasura, Kabupaten Sukoharjo &bull; Telp: (0271) 717417 &bull; Email: ums@ums.ac.id</p>
                </div>
            </div>
            <div class="text-right text-xs text-slate-500">
                <div class="font-bold text-slate-900 uppercase">Dokumen Resmi</div>
                <div>No: DOK/LAB/{{ date('Ym') }}/{{ str_pad((string) count($laporans), 3, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- Document Title & Meta -->
        <div class="text-center mb-6">
            <h2 class="text-lg font-extrabold uppercase tracking-wide text-slate-900 underline">
                LAPORAN REKAPITULASI KERUSAKAN PERANGKAT LAB
            </h2>
            <div class="text-xs text-slate-600 mt-1 flex items-center justify-center space-x-4">
                <span><strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB</span>
                <span>&bull;</span>
                <span><strong>Ruang Lab:</strong> {{ $filterLab }}</span>
                <span>&bull;</span>
                <span><strong>Total Data:</strong> {{ count($laporans) }} Kejadian</span>
            </div>
        </div>

        <!-- Data Table -->
        <table class="w-full text-left text-xs border border-slate-300 border-collapse mb-8">
            <thead>
                <tr class="bg-slate-100 text-slate-800 font-bold uppercase text-[10px] border-b border-slate-300">
                    <th class="border border-slate-300 p-2 text-center w-8">No</th>
                    <th class="border border-slate-300 p-2">Kode Tiket</th>
                    <th class="border border-slate-300 p-2">Perangkat / Lab</th>
                    <th class="border border-slate-300 p-2">Pelapor</th>
                    <th class="border border-slate-300 p-2">Kategori</th>
                    <th class="border border-slate-300 p-2">Deskripsi Kerusakan</th>
                    <th class="border border-slate-300 p-2 text-center">Status</th>
                    <th class="border border-slate-300 p-2">Tindakan / Teknisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $idx => $item)
                    <tr class="border-b border-slate-200">
                        <td class="border border-slate-300 p-2 text-center font-mono">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 p-2 font-mono font-bold whitespace-nowrap">#{{ $item->kode_laporan }}</td>
                        <td class="border border-slate-300 p-2">
                            <span class="font-bold">{{ $item->nomor_perangkat }}</span><br>
                            <span class="text-slate-500 text-[10px]">{{ $item->nama_lab }}</span>
                        </td>
                        <td class="border border-slate-300 p-2">
                            <span class="font-semibold">{{ $item->nama_pelapor }}</span><br>
                            <span class="text-slate-500 text-[10px]">{{ $item->nim_nip ?? '-' }}</span>
                        </td>
                        <td class="border border-slate-300 p-2 capitalize">
                            {{ $item->kategori }}<br>
                            <span class="text-[10px] text-slate-500">Urgensi: {{ $item->tingkat_urgensi }}</span>
                        </td>
                        <td class="border border-slate-300 p-2 max-w-[200px] text-slate-700">
                            {{ $item->deskripsi }}
                        </td>
                        <td class="border border-slate-300 p-2 text-center whitespace-nowrap">
                            @if($item->status === 'selesai')
                                <span class="text-emerald-700 font-bold uppercase text-[10px]">Selesai</span>
                            @elseif($item->status === 'proses')
                                <span class="text-blue-700 font-bold uppercase text-[10px]">Proses</span>
                            @elseif($item->status === 'ditolak')
                                <span class="text-rose-700 font-bold uppercase text-[10px]">Ditolak</span>
                            @else
                                <span class="text-amber-700 font-bold uppercase text-[10px]">Menunggu</span>
                            @endif
                        </td>
                        <td class="border border-slate-300 p-2 max-w-[180px] text-slate-700">
                            @if($item->nama_petugas)
                                <span class="font-semibold text-slate-900">{{ $item->nama_petugas }}</span>:
                            @endif
                            <span>{{ $item->catatan_petugas ?? '-' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="border border-slate-300 p-4 text-center text-slate-500">
                            Tidak ada data laporan kerusakan lab untuk periode atau kriteria yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Signatures Section -->
        <div class="mt-12 pt-4 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-600 mb-16">Mengetahui,<br><strong>Koordinator Laboratorium</strong></p>
                <div class="w-48 mx-auto border-b border-slate-800"></div>
                <p class="font-bold text-slate-900 mt-1">Dr. Hendra Saputra, M.Kom</p>
                <p class="text-[10px] text-slate-500">NIP. 198503152010121002</p>
            </div>
            <div>
                <p class="text-slate-600 mb-16">Dicetak oleh,<br><strong>Kepala Teknisi Lab Komputer</strong></p>
                <div class="w-48 mx-auto border-b border-slate-800"></div>
                <p class="font-bold text-slate-900 mt-1">Rian Hidayat, S.Kom</p>
                <p class="text-[10px] text-slate-500">Teknisi Senior Lab Komputer</p>
            </div>
        </div>

    </div>

</body>
</html>
