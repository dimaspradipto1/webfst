<?php

namespace App\Http\Controllers;

use App\DataTables\UserDataTable;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar pengguna via DataTables.
     */
    public function index(UserDataTable $dataTables)
    {
        return $dataTables->render('pages.user.index');
    }

    /**
     * Tampilkan form tambah pengguna.
     */
    public function create(): View
    {
        return view('pages.user.create');
    }

    /**
     * Simpan pengguna baru ke database.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $roles = is_array($request->roles) ? implode(',', array_filter($request->roles)) : $request->roles;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'roles' => $roles ?: 'user',
        ]);
        $this->syncLab($request, $user);
        $this->syncProdi($request, $user);
        $this->syncJabatan($request, $user);

        alert()->success('Berhasil!', 'Pengguna berhasil ditambahkan.');

        return redirect()->route('user.index');
    }

    /**
     * Tampilkan form edit pengguna.
     */
    public function edit(User $user): View
    {
        return view('pages.user.edit', compact('user'));
    }

    /**
     * Update data pengguna.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $roles = is_array($request->roles) ? implode(',', array_filter($request->roles)) : $request->roles;

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'roles' => $roles ?: 'user',
        ];

        // Hanya update password jika field diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $this->syncLab($request, $user);
        $this->syncProdi($request, $user);
        $this->syncJabatan($request, $user);

        alert()->success('Berhasil!', 'Data pengguna berhasil diperbarui.');

        return redirect()->route('user.index');
    }

    /** Jabatan struktural (tujuan disposisi Saran) — hanya bila bagian jabatan ada di form */
    private function syncJabatan(UserRequest $request, User $user): void
    {
        if ($request->has('jabatan_form')) {
            $user->jabatans()->sync(\App\Models\Jabatan::whereIn('id', array_map('intval', (array) $request->input('jabatan_ids', [])))->pluck('id')->all());
        }
    }

    /** Lab yang dikelola akun laboran (dikosongkan bila peran laboran dicabut) */
    private function syncLab(UserRequest $request, User $user): void
    {
        $ids = in_array('laboran', (array) $request->roles, true)
            ? \App\Models\Sarana::whereIn('id', array_map('intval', (array) $request->input('laboratorium', [])))->pluck('id')->all()
            : [];
        $user->laboratorium()->sync($ids);
    }

    /** Prodi yang dikelola akun "prodi" (dikosongkan bila peran dicabut) */
    private function syncProdi(UserRequest $request, User $user): void
    {
        $ids = in_array('prodi', (array) $request->roles, true)
            ? \App\Models\Layanan::whereIn('id', array_map('intval', (array) $request->input('prodi_kelolaan', [])))->pluck('id')->all()
            : [];
        $user->prodiKelolaan()->sync($ids);
    }

    /**
     * Hapus pengguna.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Cegah hapus akun sendiri
        if ($user->id === Auth::id()) {
            alert()->error('Gagal!', 'Anda tidak bisa menghapus akun Anda sendiri.');

            return redirect()->route('user.index');
        }

        $user->delete();

        alert()->success('Berhasil!', 'Pengguna berhasil dihapus.');

        return redirect()->route('user.index');
    }

    /**
     * Tampilkan halaman My Profile untuk user yang sedang login.
     */
    public function myProfile(): View
    {
        $user = Auth::user();

        return view('pages.user.my-profile', compact('user'));
    }

    /**
     * Update profil (nama & email) user yang sedang login.
     */
    public function updateMyProfile(UserRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        alert()->success('Berhasil!', 'Profil akun Anda berhasil diperbarui.');

        return redirect()->route('user.my-profile');
    }

    /**
     * Update password user yang sedang login.
     */
    public function updateMyPassword(UserRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        alert()->success('Berhasil!', 'Password akun Anda berhasil diperbarui.');

        return redirect()->route('user.my-profile');
    }

    /**
     * Tampilkan form update password.
     */
    public function updatePasswordForm(User $user): View
    {
        return view('pages.user.update-password', compact('user'));
    }

    /**
     * Proses update password pengguna (oleh Admin).
     */
    public function updatePassword(UserRequest $request, User $user): RedirectResponse
    {
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        alert()->success('Berhasil!', 'Password pengguna berhasil diperbarui.');

        return redirect()->route('user.index');
    }
}
