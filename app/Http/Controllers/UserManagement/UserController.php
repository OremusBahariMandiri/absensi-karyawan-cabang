<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use App\Models\LokasiKerja;
use App\Models\Perusahaan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with(['role', 'perusahaan', 'lokasiKerja'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_karyawan', 'like', "%{$search}%")
                        ->orWhere('nrk', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user-management.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
        $lokasiKerjas = LokasiKerja::orderBy('nama_lokasi')->get();
        $jamKerjas = JamKerja::orderBy('nama_jam_kerja')->get();

        return view('user-management.users.create', compact('roles', 'perusahaans', 'lokasiKerjas', 'jamKerjas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $validated['password'] = Hash::make($validated['password']);
        $validated['lokasi_kerja_fleksibel'] = $request->boolean('lokasi_kerja_fleksibel');

        User::create($validated);

        return redirect()->route('user-management.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();
        $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
        $lokasiKerjas = LokasiKerja::orderBy('nama_lokasi')->get();
        $jamKerjas = JamKerja::orderBy('nama_jam_kerja')->get();

        return view('user-management.users.edit', compact('user', 'roles', 'perusahaans', 'lokasiKerjas', 'jamKerjas'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate($this->rules($user->id));

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['lokasi_kerja_fleksibel'] = $request->boolean('lokasi_kerja_fleksibel');

        $user->update($validated);

        return redirect()->route('user-management.users.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('user-management.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function rules(?int $userId = null): array
    {
        $passwordRule = $userId ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'];
        $nrkUnique = Rule::unique('users', 'nrk')->ignore($userId);
        $emailUnique = Rule::unique('users', 'email')->ignore($userId);

        return [
            'nama_karyawan' => ['required', 'string', 'max:255'],
            'nrk' => ['required', 'string', 'max:50', $nrkUnique],
            'email' => ['required', 'email', 'max:255', $emailUnique],
            'password' => $passwordRule,
            'departemen' => ['nullable', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'wilayah_kerja' => ['nullable', 'string', 'max:255'],
            'perusahaan_id' => ['nullable', 'exists:a01_perusahaan,id'],
            'lokasi_kerja_id' => ['nullable', 'exists:a02_lokasi_kerja,id'],
            'jam_kerja_id' => ['nullable', 'exists:a03_jam_kerja,id'],
            'status' => ['required', 'in:aktif,tidak_aktif'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];
    }
}
