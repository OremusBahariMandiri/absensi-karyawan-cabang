<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\LaporanPekerjaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PekerjaanHarianController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $laporan = LaporanPekerjaan::where('user_id', $user->id)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('pekerjaan-harian.index', [
            'laporan' => $laporan,
            'absensiHariIni' => $absensiHariIni,
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        if (! $absensiHariIni || ! $absensiHariIni->sudahCheckin()) {
            return redirect()->route('pekerjaan-harian.index')
                ->with('error', 'Anda harus melakukan check-in absensi hari ini sebelum mengisi laporan pekerjaan.');
        }

        return view('pekerjaan-harian.create', compact('absensiHariIni'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        if (! $absensiHariIni || ! $absensiHariIni->sudahCheckin()) {
            return redirect()->route('pekerjaan-harian.index')
                ->with('error', 'Anda harus melakukan check-in absensi hari ini sebelum mengisi laporan pekerjaan.');
        }

        $validated = $request->validate([
            'judul_pekerjaan' => ['required', 'string', 'max:255'],
            'deskripsi_pekerjaan' => ['required', 'string'],
        ]);

        LaporanPekerjaan::create([
            'b01_absensi_id' => $absensiHariIni->id,
            'user_id' => $user->id,
            'tanggal' => $today,
            'judul_pekerjaan' => $validated['judul_pekerjaan'],
            'deskripsi_pekerjaan' => $validated['deskripsi_pekerjaan'],
        ]);

        return redirect()->route('pekerjaan-harian.index')
            ->with('status', 'Laporan pekerjaan berhasil disimpan.');
    }

    public function edit(LaporanPekerjaan $pekerjaanHarian): View
    {
        $this->authorizeOwner($pekerjaanHarian);

        return view('pekerjaan-harian.edit', ['laporan' => $pekerjaanHarian]);
    }

    public function update(Request $request, LaporanPekerjaan $pekerjaanHarian): RedirectResponse
    {
        $this->authorizeOwner($pekerjaanHarian);

        $validated = $request->validate([
            'judul_pekerjaan' => ['required', 'string', 'max:255'],
            'deskripsi_pekerjaan' => ['required', 'string'],
        ]);

        $pekerjaanHarian->update($validated);

        return redirect()->route('pekerjaan-harian.index')
            ->with('status', 'Laporan pekerjaan berhasil diperbarui.');
    }

    public function destroy(LaporanPekerjaan $pekerjaanHarian): RedirectResponse
    {
        $this->authorizeOwner($pekerjaanHarian);

        $pekerjaanHarian->delete();

        return redirect()->route('pekerjaan-harian.index')
            ->with('status', 'Laporan pekerjaan berhasil dihapus.');
    }

    private function authorizeOwner(LaporanPekerjaan $pekerjaanHarian): void
    {
        abort_unless($pekerjaanHarian->user_id === Auth::id(), 403);
    }
}
