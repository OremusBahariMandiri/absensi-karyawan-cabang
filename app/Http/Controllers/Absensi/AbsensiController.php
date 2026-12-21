<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Support\GeoHelper;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $riwayat = Absensi::where('user_id', $user->id)
            ->latest('tanggal')
            ->limit(10)
            ->get();

        return view('absensi.index', [
            'user' => $user,
            'absensiHariIni' => $absensiHariIni,
            'riwayat' => $riwayat,
            'zonaWaktu' => $zonaWaktu,
            'labelZonaWaktu' => $user->lokasiKerja?->labelZonaWaktu() ?? 'WIB',
        ]);
    }

    public function checkinForm(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->lokasi_kerja_id || ! $user->jam_kerja_id) {
            return redirect()->route('absensi.index')
                ->with('error', 'Akun Anda belum diatur lokasi kerja dan/atau jam kerja. Hubungi admin.');
        }

        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        if (Absensi::where('user_id', $user->id)->where('tanggal', $today)->exists()) {
            return redirect()->route('absensi.index')
                ->with('error', 'Anda sudah melakukan absen hari ini.');
        }

        return view('absensi.form', [
            'mode' => 'checkin',
            'user' => $user,
            'zonaWaktu' => $zonaWaktu,
        ]);
    }

    public function checkoutForm(): View|RedirectResponse
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $today = Carbon::now($zonaWaktu)->toDateString();

        $absensi = Absensi::where('user_id', $user->id)->where('tanggal', $today)->first();

        if (! $absensi || ! $absensi->sudahCheckin()) {
            return redirect()->route('absensi.index')
                ->with('error', 'Anda belum melakukan check-in hari ini.');
        }

        if ($absensi->sudahCheckout()) {
            return redirect()->route('absensi.index')
                ->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        return view('absensi.form', [
            'mode' => 'checkout',
            'user' => $user,
            'zonaWaktu' => $zonaWaktu,
        ]);
    }

    public function checkin(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->lokasi_kerja_id || ! $user->jam_kerja_id) {
            return back()->with('error', 'Akun Anda belum diatur lokasi kerja dan/atau jam kerja. Hubungi admin.');
        }

        $lokasiKerjaUser = $user->lokasiKerja;
        $zonaWaktu = $lokasiKerjaUser?->zona_waktu ?? config('app.timezone');
        $now = Carbon::now($zonaWaktu);
        $today = $now->toDateString();

        if (Absensi::where('user_id', $user->id)->where('tanggal', $today)->exists()) {
            return back()->with('error', 'Anda sudah melakukan absen hari ini.');
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'foto' => ['required', 'string'],
        ]);

        $lokasiKerja = $user->lokasiKerja;
        $jamKerja = $user->jamKerja;

        $jarak = null;
        if ($lokasiKerja && $lokasiKerja->latitude !== null && $lokasiKerja->longitude !== null) {
            $jarak = (int) round(GeoHelper::jarakMeter(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                (float) $lokasiKerja->latitude,
                (float) $lokasiKerja->longitude,
            ));

            if (! $user->lokasi_kerja_fleksibel && $jarak > $lokasiKerja->radius_meter) {
                return back()->with('error', "Anda berada sekitar {$jarak} meter dari lokasi kerja ({$lokasiKerja->nama_lokasi}). Maksimal radius absen adalah {$lokasiKerja->radius_meter} meter.");
            }
        }

        $foto = $this->simpanFoto($validated['foto'], $user->id, 'checkin');

        $waktuMulai = $jamKerja ? Carbon::createFromFormat('H:i:s', $jamKerja->waktu_mulai->format('H:i:s'), $zonaWaktu) : null;
        $status = 'tepat_waktu';
        if ($waktuMulai) {
            $batasMulai = $now->copy()->startOfDay()->setTimeFrom($waktuMulai);
            $status = $now->gt($batasMulai) ? 'terlambat' : 'tepat_waktu';
        }

        try {
            Absensi::create([
                'user_id' => $user->id,
                'tanggal' => $today,
                'jam_kerja_id' => $user->jam_kerja_id,
                'lokasi_kerja_id' => $user->lokasi_kerja_id,
                'checkin_at' => $now,
                'checkin_latitude' => $validated['latitude'],
                'checkin_longitude' => $validated['longitude'],
                'checkin_jarak_meter' => $jarak,
                'checkin_foto' => $foto,
                'checkin_status' => $status,
            ]);
        } catch (QueryException $e) {
            return back()->with('error', 'Anda sudah melakukan absen hari ini.');
        }

        return redirect()->route('absensi.index')->with('status', 'Check-in berhasil dicatat.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $zonaWaktu = $user->lokasiKerja?->zona_waktu ?? config('app.timezone');
        $now = Carbon::now($zonaWaktu);
        $today = $now->toDateString();

        $absensi = Absensi::where('user_id', $user->id)->where('tanggal', $today)->first();

        if (! $absensi || ! $absensi->sudahCheckin()) {
            return back()->with('error', 'Anda belum melakukan check-in hari ini.');
        }

        if ($absensi->sudahCheckout()) {
            return back()->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'foto' => ['required', 'string'],
        ]);

        $lokasiKerja = $user->lokasiKerja;
        $jamKerja = $user->jamKerja;

        $jarak = null;
        if ($lokasiKerja && $lokasiKerja->latitude !== null && $lokasiKerja->longitude !== null) {
            $jarak = (int) round(GeoHelper::jarakMeter(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                (float) $lokasiKerja->latitude,
                (float) $lokasiKerja->longitude,
            ));

            if (! $user->lokasi_kerja_fleksibel && $jarak > $lokasiKerja->radius_meter) {
                return back()->with('error', "Anda berada sekitar {$jarak} meter dari lokasi kerja ({$lokasiKerja->nama_lokasi}). Maksimal radius absen adalah {$lokasiKerja->radius_meter} meter.");
            }
        }

        $foto = $this->simpanFoto($validated['foto'], $user->id, 'checkout');

        $waktuPulang = $jamKerja ? Carbon::createFromFormat('H:i:s', $jamKerja->waktu_pulang->format('H:i:s'), $zonaWaktu) : null;
        $status = 'tepat_waktu';
        if ($waktuPulang) {
            $batasPulang = $now->copy()->startOfDay()->setTimeFrom($waktuPulang);
            $status = $now->lt($batasPulang) ? 'pulang_cepat' : 'tepat_waktu';
        }

        $absensi->update([
            'checkout_at' => $now,
            'checkout_latitude' => $validated['latitude'],
            'checkout_longitude' => $validated['longitude'],
            'checkout_jarak_meter' => $jarak,
            'checkout_foto' => $foto,
            'checkout_status' => $status,
        ]);

        return redirect()->route('absensi.index')->with('status', 'Check-out berhasil dicatat.');
    }

    /**
     * Simpan foto selfie (base64 dari kamera) ke storage publik.
     */
    private function simpanFoto(string $base64, int $userId, string $tipe): string
    {
        $data = $base64;

        if (preg_match('/^data:image\/(\w+);base64,/', $data, $matches)) {
            $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
            $data = substr($data, strpos($data, ',') + 1);
        } else {
            $extension = 'jpg';
        }

        $data = base64_decode($data);

        $path = "absensi/{$userId}/".now()->format('Y-m-d')."-{$tipe}-".uniqid().".{$extension}";

        Storage::disk('public')->put($path, $data);

        return $path;
    }
}
