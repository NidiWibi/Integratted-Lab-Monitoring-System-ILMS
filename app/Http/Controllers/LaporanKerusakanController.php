<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LaporanKerusakanController extends Controller
{
    /**
     * Display a listing of the resource with filters and summary metrics.
     */
    public function index(Request $request): View
    {
        $query = LaporanKerusakan::query()->latest();

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('kode_laporan', 'like', "%{$search}%")
                    ->orWhere('nama_pelapor', 'like', "%{$search}%")
                    ->orWhere('nomor_perangkat', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('nama_lab', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        // Kategori filter
        if ($request->filled('kategori') && $request->input('kategori') !== 'all') {
            $query->where('kategori', $request->input('kategori'));
        }

        // Lab filter
        if ($request->filled('lab') && $request->input('lab') !== 'all') {
            $query->where('nama_lab', $request->input('lab'));
        }

        // Urgensi filter
        if ($request->filled('urgensi') && $request->input('urgensi') !== 'all') {
            $query->where('tingkat_urgensi', $request->input('urgensi'));
        }

        $laporans = $query->paginate(10)->withQueryString();

        // Metrics calculations
        $metrics = [
            'total' => LaporanKerusakan::count(),
            'menunggu' => LaporanKerusakan::where('status', 'menunggu')->count(),
            'proses' => LaporanKerusakan::where('status', 'proses')->count(),
            'selesai' => LaporanKerusakan::where('status', 'selesai')->count(),
            'ditolak' => LaporanKerusakan::where('status', 'ditolak')->count(),
            'urgent' => LaporanKerusakan::where('tingkat_urgensi', 'tinggi')->whereIn('status', ['menunggu', 'proses'])->count(),
        ];

        return view('laporan.index', [
            'laporans' => $laporans,
            'metrics' => $metrics,
            'labs' => LaporanKerusakan::listLaboratorium(),
            'perangkatList' => LaporanKerusakan::listPerangkat(),
            'kategoriList' => LaporanKerusakan::listKategori(),
            'urgensiList' => LaporanKerusakan::listUrgensi(),
            'statusList' => LaporanKerusakan::listStatus(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('laporan.create', [
            'labs' => LaporanKerusakan::listLaboratorium(),
            'perangkatList' => LaporanKerusakan::listPerangkat(),
            'kategoriList' => LaporanKerusakan::listKategori(),
            'urgensiList' => LaporanKerusakan::listUrgensi(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'kontak' => ['nullable', 'string', 'max:50'],
            'nama_lab' => ['required', 'string', 'max:255'],
            'nomor_perangkat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'in:hardware,software,jaringan,fasilitas'],
            'tingkat_urgensi' => ['required', 'string', 'in:rendah,sedang,tinggi'],
            'deskripsi' => ['required', 'string'],
            'foto_kerusakan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'nama_pelapor.required' => 'Nama pelapor wajib diisi.',
            'nama_lab.required' => 'Laboratorium wajib dipilih.',
            'nomor_perangkat.required' => 'Nomor PC / Perangkat wajib diisi.',
            'kategori.required' => 'Kategori kerusakan wajib dipilih.',
            'tingkat_urgensi.required' => 'Tingkat urgensi wajib ditentukan.',
            'deskripsi.required' => 'Deskripsi kerusakan wajib diisi secara detail.',
            'foto_kerusakan.image' => 'File foto harus berupa gambar.',
            'foto_kerusakan.max' => 'Ukuran foto maksimal adalah 4MB.',
        ]);

        if ($request->hasFile('foto_kerusakan')) {
            $path = $request->file('foto_kerusakan')->store('kerusakan', 'public');
            $validated['foto_kerusakan'] = $path;
        }

        $validated['status'] = 'menunggu';

        $laporan = LaporanKerusakan::create($validated);

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan berhasil dikirim dengan Kode Tiket: {$laporan->kode_laporan}");
    }

    /**
     * Display the specified resource.
     */
    public function show(LaporanKerusakan $laporan): View
    {
        return view('laporan.show', [
            'laporan' => $laporan,
            'statusList' => LaporanKerusakan::listStatus(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaporanKerusakan $laporan): View
    {
        return view('laporan.edit', [
            'laporan' => $laporan,
            'labs' => LaporanKerusakan::listLaboratorium(),
            'perangkatList' => LaporanKerusakan::listPerangkat(),
            'kategoriList' => LaporanKerusakan::listKategori(),
            'urgensiList' => LaporanKerusakan::listUrgensi(),
            'statusList' => LaporanKerusakan::listStatus(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LaporanKerusakan $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'kontak' => ['nullable', 'string', 'max:50'],
            'nama_lab' => ['required', 'string', 'max:255'],
            'nomor_perangkat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'in:hardware,software,jaringan,fasilitas'],
            'tingkat_urgensi' => ['required', 'string', 'in:rendah,sedang,tinggi'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'string', 'in:menunggu,proses,selesai,ditolak'],
            'catatan_petugas' => ['nullable', 'string'],
            'nama_petugas' => ['nullable', 'string', 'max:255'],
            'foto_kerusakan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('foto_kerusakan')) {
            // Delete old photo if exists
            if ($laporan->foto_kerusakan && Storage::disk('public')->exists($laporan->foto_kerusakan)) {
                Storage::disk('public')->delete($laporan->foto_kerusakan);
            }
            $path = $request->file('foto_kerusakan')->store('kerusakan', 'public');
            $validated['foto_kerusakan'] = $path;
        }

        if ($validated['status'] === 'selesai' && ! $laporan->tanggal_selesai) {
            $validated['tanggal_selesai'] = now();
        } elseif ($validated['status'] !== 'selesai') {
            $validated['tanggal_selesai'] = null;
        }

        if (empty($validated['nama_petugas']) && $request->user()) {
            $validated['nama_petugas'] = $request->user()->name;
        }

        $laporan->update($validated);

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Data laporan berhasil diperbarui.');
    }

    /**
     * Quick status update handler from modal or inline form.
     */
    public function updateStatus(Request $request, LaporanKerusakan $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:menunggu,proses,selesai,ditolak'],
            'nama_petugas' => ['nullable', 'string', 'max:255'],
            'catatan_petugas' => ['nullable', 'string'],
        ]);

        $data = [
            'status' => $validated['status'],
            'nama_petugas' => $validated['nama_petugas'] ?: ($laporan->nama_petugas ?: $request->user()?->name),
            'catatan_petugas' => $validated['catatan_petugas'],
        ];

        if ($validated['status'] === 'selesai') {
            $data['tanggal_selesai'] = now();
        } elseif ($laporan->status === 'selesai' && $validated['status'] !== 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        $laporan->update($data);

        return back()->with('success', "Status laporan {$laporan->kode_laporan} berhasil diperbarui menjadi: ".$laporan->status_label);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaporanKerusakan $laporan): RedirectResponse
    {
        if ($laporan->foto_kerusakan && Storage::disk('public')->exists($laporan->foto_kerusakan)) {
            Storage::disk('public')->delete($laporan->foto_kerusakan);
        }

        $kode = $laporan->kode_laporan;
        $laporan->delete();

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan {$kode} berhasil dihapus.");
    }

    /**
     * Print-friendly summary report view.
     */
    public function print(Request $request): View
    {
        $query = LaporanKerusakan::query()->latest();

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('lab') && $request->input('lab') !== 'all') {
            $query->where('nama_lab', $request->input('lab'));
        }

        $laporans = $query->get();

        return view('laporan.print', [
            'laporans' => $laporans,
            'filterLab' => $request->input('lab', 'Semua Lab'),
            'filterStatus' => $request->input('status', 'Semua Status'),
        ]);
    }

    /**
     * Display visual floor plan and PC desk layout for a lab.
     */
    public function denah(Request $request): View
    {
        $labs = LaporanKerusakan::listLaboratorium();
        $selectedLab = $request->input('lab', $labs[0] ?? 'Lab Komputer RPL 1');

        if (! in_array($selectedLab, $labs, true)) {
            $selectedLab = $labs[0] ?? 'Lab Komputer RPL 1';
        }

        // Generate standard PC layout list: PC-01 to PC-30 (5 rows x 6 columns)
        $totalPcs = 30;
        $pcList = [];
        for ($i = 1; $i <= $totalPcs; $i++) {
            $pcList[] = 'PC-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
        }

        // Get all reports for the selected lab
        $reports = LaporanKerusakan::where('nama_lab', $selectedLab)
            ->latest()
            ->get();

        // Map reports by PC number
        $pcData = [];
        foreach ($pcList as $pcCode) {
            // Priority 1: Check active reports (menunggu or proses)
            $activeReport = $reports->first(function ($item) use ($pcCode) {
                return strtoupper(trim((string) $item->nomor_perangkat)) === $pcCode && in_array($item->status, ['menunggu', 'proses'], true);
            });

            // Priority 2: If no active, check most recent report (e.g. selesai or ditolak)
            $targetReport = $activeReport ?? $reports->first(function ($item) use ($pcCode) {
                return strtoupper(trim((string) $item->nomor_perangkat)) === $pcCode;
            });

            $status = 'normal';
            $label = 'Normal / Siap Pakai';

            if ($targetReport) {
                if ($targetReport->status === 'menunggu') {
                    $status = 'rusak';
                    $label = 'Rusak / Menunggu';
                } elseif ($targetReport->status === 'proses') {
                    $status = 'proses';
                    $label = 'Sedang Diperbaiki';
                } elseif ($targetReport->status === 'selesai') {
                    $status = 'selesai';
                    $label = 'Sudah Diperbaiki';
                }
            }

            $pcData[$pcCode] = [
                'code' => $pcCode,
                'status' => $status,
                'label' => $label,
                'report' => $targetReport,
            ];
        }

        // Other lab facilities (Proyektor, Switch, AC)
        $facilityNames = ['Proyektor Utama', 'Switch Rack 01', 'AC Ruang Lab'];
        $facilityData = [];
        foreach ($facilityNames as $facName) {
            $facReport = $reports->first(function ($item) use ($facName) {
                return str_contains(strtoupper((string) $item->nomor_perangkat), strtoupper($facName))
                    || str_contains(strtoupper($facName), strtoupper((string) $item->nomor_perangkat));
            });

            $facStatus = 'normal';
            if ($facReport) {
                if ($facReport->status === 'menunggu') {
                    $facStatus = 'rusak';
                } elseif ($facReport->status === 'proses') {
                    $facStatus = 'proses';
                } elseif ($facReport->status === 'selesai') {
                    $facStatus = 'selesai';
                }
            }

            $facilityData[$facName] = [
                'name' => $facName,
                'status' => $facStatus,
                'report' => $facReport,
            ];
        }

        // Summary counts
        $counts = [
            'total' => $totalPcs,
            'normal' => count(array_filter($pcData, fn ($p) => $p['status'] === 'normal')),
            'rusak' => count(array_filter($pcData, fn ($p) => $p['status'] === 'rusak')),
            'proses' => count(array_filter($pcData, fn ($p) => $p['status'] === 'proses')),
            'selesai' => count(array_filter($pcData, fn ($p) => $p['status'] === 'selesai')),
        ];

        return view('laporan.denah', [
            'labs' => $labs,
            'selectedLab' => $selectedLab,
            'pcData' => $pcData,
            'facilityData' => $facilityData,
            'counts' => $counts,
            'perangkatList' => LaporanKerusakan::listPerangkat(),
            'kategoriList' => LaporanKerusakan::listKategori(),
            'urgensiList' => LaporanKerusakan::listUrgensi(),
            'statusList' => LaporanKerusakan::listStatus(),
        ]);
    }
}
