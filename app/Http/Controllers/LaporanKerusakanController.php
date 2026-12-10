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

        $laporan->update($validated);

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Data laporan berhasil diperbarui.');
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
}
