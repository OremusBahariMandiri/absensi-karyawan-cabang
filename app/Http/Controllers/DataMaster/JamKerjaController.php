<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JamKerjaController extends Controller
{
    public function index(Request $request): View
    {
        $jamKerja = JamKerja::when($request->search, function ($query, $search) {
                $query->where('nama_jam_kerja', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('data-master.jam-kerja.index', compact('jamKerja'));
    }

    public function create(): View
    {
        return view('data-master.jam-kerja.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jam_kerja' => ['required', 'string', 'max:255'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_pulang' => ['required', 'date_format:H:i'],
        ]);

        JamKerja::create($validated);

        return redirect()->route('data-master.jam-kerja.index')
            ->with('status', 'Jam kerja berhasil ditambahkan.');
    }

    public function edit(JamKerja $jamKerja): View
    {
        return view('data-master.jam-kerja.edit', compact('jamKerja'));
    }

    public function update(Request $request, JamKerja $jamKerja): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jam_kerja' => ['required', 'string', 'max:255'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_pulang' => ['required', 'date_format:H:i'],
        ]);

        $jamKerja->update($validated);

        return redirect()->route('data-master.jam-kerja.index')
            ->with('status', 'Jam kerja berhasil diperbarui.');
    }

    public function destroy(JamKerja $jamKerja): RedirectResponse
    {
        $jamKerja->delete();

        return redirect()->route('data-master.jam-kerja.index')
            ->with('status', 'Jam kerja berhasil dihapus.');
    }
}
