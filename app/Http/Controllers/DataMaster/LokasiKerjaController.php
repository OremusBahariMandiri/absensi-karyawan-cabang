<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\LokasiKerja;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LokasiKerjaController extends Controller
{
    public function index(Request $request): View
    {
        $lokasiKerja = LokasiKerja::with('perusahaan')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('data-master.lokasi-kerja.index', compact('lokasiKerja'));
    }

    public function create(): View
    {
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();

        return view('data-master.lokasi-kerja.create', compact('perusahaans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        LokasiKerja::create($validated);

        return redirect()->route('data-master.lokasi-kerja.index')
            ->with('status', 'Lokasi kerja berhasil ditambahkan.');
    }

    public function edit(LokasiKerja $lokasiKerja): View
    {
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();

        return view('data-master.lokasi-kerja.edit', compact('lokasiKerja', 'perusahaans'));
    }

    public function update(Request $request, LokasiKerja $lokasiKerja): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $lokasiKerja->update($validated);

        return redirect()->route('data-master.lokasi-kerja.index')
            ->with('status', 'Lokasi kerja berhasil diperbarui.');
    }

    public function destroy(LokasiKerja $lokasiKerja): RedirectResponse
    {
        $lokasiKerja->delete();

        return redirect()->route('data-master.lokasi-kerja.index')
            ->with('status', 'Lokasi kerja berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'perusahaan_id' => ['required', 'exists:a01_perusahaan,id'],
            'alamat' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius_meter' => ['required', 'integer', 'min:1', 'max:5000'],
            'zona_waktu' => ['required', 'string', 'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'],
        ];
    }
}
