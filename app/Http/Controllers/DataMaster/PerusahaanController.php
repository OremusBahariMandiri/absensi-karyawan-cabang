<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function index(Request $request): View
    {
        $perusahaans = Perusahaan::withCount('lokasiKerja')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_perusahaan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('data-master.perusahaans.index', compact('perusahaans'));
    }

    public function create(): View
    {
        return view('data-master.perusahaans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,tidak_aktif'],
        ]);

        Perusahaan::create($validated);

        return redirect()->route('data-master.perusahaans.index')
            ->with('status', 'Perusahaan berhasil ditambahkan.');
    }

    public function edit(Perusahaan $perusahaan): View
    {
        return view('data-master.perusahaans.edit', compact('perusahaan'));
    }

    public function update(Request $request, Perusahaan $perusahaan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,tidak_aktif'],
        ]);

        $perusahaan->update($validated);

        return redirect()->route('data-master.perusahaans.index')
            ->with('status', 'Perusahaan berhasil diperbarui.');
    }

    public function destroy(Perusahaan $perusahaan): RedirectResponse
    {
        $perusahaan->delete();

        return redirect()->route('data-master.perusahaans.index')
            ->with('status', 'Perusahaan berhasil dihapus.');
    }
}
