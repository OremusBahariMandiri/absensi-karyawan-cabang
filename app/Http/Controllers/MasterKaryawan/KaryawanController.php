<?php

namespace App\Http\Controllers\MasterKaryawan;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use App\Models\LokasiKerja;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    /**
     * Hanya menampilkan pengguna dengan role "Karyawan" dan status aktif.
     * Halaman ini adalah salinan terbatas dari Master Pengguna: tidak ada
     * tambah/hapus, dan edit hanya untuk pengaturan operasional (lokasi
     * kerja, jam kerja, dan status lokasi kerja fleksibel).
     */
    public function index(Request $request): View
    {
        $karyawan = User::with(['perusahaan', 'lokasiKerja', 'jamKerja'])
            ->whereHas('role', function ($query) {
                $query->where('name', 'Karyawan');
            })
            ->where('status', 'aktif')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_karyawan', 'like', "%{$search}%")
                        ->orWhere('nrk', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master-karyawan.index', compact('karyawan'));
    }

    public function edit(User $karyawan): View
    {
        $this->ensureIsKaryawanAktif($karyawan);

        $lokasiKerjas = LokasiKerja::orderBy('nama_lokasi')->get();
        $jamKerjas = JamKerja::orderBy('nama_jam_kerja')->get();

        return view('master-karyawan.edit', [
            'karyawan' => $karyawan,
            'lokasiKerjas' => $lokasiKerjas,
            'jamKerjas' => $jamKerjas,
        ]);
    }

    public function update(Request $request, User $karyawan): RedirectResponse
    {
        $this->ensureIsKaryawanAktif($karyawan);

        $validated = $request->validate([
            'lokasi_kerja_id' => ['nullable', 'exists:a02_lokasi_kerja,id'],
            'jam_kerja_id' => ['nullable', 'exists:a03_jam_kerja,id'],
        ]);

        $validated['lokasi_kerja_fleksibel'] = $request->boolean('lokasi_kerja_fleksibel');

        // Update langsung ke tabel users, sumber data yang sama dengan Master Pengguna.
        $karyawan->update($validated);

        return redirect()->route('master-karyawan.index')
            ->with('status', 'Data operasional karyawan berhasil diperbarui.');
    }

    private function ensureIsKaryawanAktif(User $karyawan): void
    {
        abort_unless(
            $karyawan->status === 'aktif' && $karyawan->hasRole('Karyawan'),
            404
        );
    }
}
