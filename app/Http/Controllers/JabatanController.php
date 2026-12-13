<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Layanan;
use App\Models\Saran;
use App\Models\Sarana;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Jabatan & Akun — daftar jabatan struktural FST beserta akun pemegangnya,
 * dipakai sebagai tujuan disposisi Saran & Masukan.
 * Dikelola oleh admin sistem dan Pengelola Saran (mis. Tata Usaha).
 */
class JabatanController extends Controller
{
    private function izin(): void
    {
        abort_unless(Saran::aksesPenuh(Auth::user()), 403, 'Menu ini khusus pengelola Saran & Masukan.');
    }

    public function index(): View
    {
        $this->izin();
        $jabatans = Jabatan::urut()->with('users:id,name,email,roles', 'prodi:layanans.id,judul', 'labs:saranas.id,nama')
            ->withCount(['sarans as aktif_count' => fn ($q) => $q->whereIn('status', ['baru', 'diproses'])])
            ->get();

        return view('pages.saran.jabatan', [
            'jabatans' => $jabatans,
            'grup' => $jabatans->groupBy('grup'),
            'prodiList' => Layanan::orderBy('id')->get(['id', 'judul']),
            'labList' => Sarana::orderBy('urutan')->orderBy('nama')->get(['id', 'nama']),
            'userList' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->izin();
        $jabatan = DB::transaction(function () use ($request) {
            $j = Jabatan::create($this->data($request) + ['urutan' => (int) Jabatan::max('urutan') + 1]);
            $this->syncCakupan($request, $j);

            return $j;
        });

        return back()->with('success', 'Jabatan "'.$jabatan->nama.'" ditambahkan.');
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $this->izin();
        DB::transaction(function () use ($request, $jabatan) {
            $jabatan->update($this->data($request, $jabatan));
            $this->syncCakupan($request, $jabatan);
        });

        return back()->with('success', 'Jabatan "'.$jabatan->nama.'" diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        $this->izin();
        $n = $jabatan->sarans()->count();
        $jabatan->delete(); // saran terkait: jabatan_id -> null (kembali ke pengelola), akun tetap ada

        return back()->with('success', 'Jabatan "'.$jabatan->nama.'" dihapus.'.($n ? " {$n} saran yang didisposisikan kembali ke pengelola." : ''));
    }

    /** Buat akun baru untuk jabatan, atau tautkan akun yang sudah ada */
    public function akun(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $this->izin();
        if ($request->input('mode') === 'ada') {
            $v = $request->validate(['user_id' => ['required', 'exists:users,id']], ['user_id.required' => 'Pilih akun yang akan ditautkan.']);
            $user = User::findOrFail($v['user_id']);
            $jabatan->users()->syncWithoutDetaching([$user->id]);

            return back()->with('success', $user->name.' ditautkan sebagai '.$jabatan->nama.'.');
        }

        $v = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8', 'max:64'],
        ], [
            'name.required' => 'Nama pemegang jabatan wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.unique' => 'Email sudah dipakai akun lain — gunakan pilihan "Akun yang sudah ada".',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);
        $sandi = ($v['password'] ?? null) ?: $this->sandiAcak();
        $user = DB::transaction(function () use ($v, $sandi, $jabatan) {
            $u = User::create(['name' => $v['name'], 'email' => strtolower($v['email']), 'password' => Hash::make($sandi), 'roles' => 'user']);
            $jabatan->users()->attach($u->id);

            return $u;
        });

        return back()->with('success', 'Akun untuk '.$jabatan->nama.' berhasil dibuat.')
            ->with('akun_baru', ['nama' => $user->name, 'email' => $user->email, 'sandi' => $sandi, 'jabatan' => $jabatan->nama]);
    }

    public function lepas(Jabatan $jabatan, User $user): RedirectResponse
    {
        $this->izin();
        // Cegah pengelola non-admin mengunci dirinya sendiri dari menu ini
        abort_if($user->id === Auth::id() && $jabatan->akses_penuh && ! Auth::user()->isAdmin(), 422, 'Anda tidak dapat melepas jabatan pengelola dari akun Anda sendiri.');
        $jabatan->users()->detach($user->id);

        return back()->with('success', $user->name.' dilepas dari jabatan '.$jabatan->nama.'. Akunnya tetap ada.');
    }

    /** Atur ulang kata sandi akun pemegang jabatan (bukan akun admin) */
    public function resetSandi(User $user): RedirectResponse
    {
        $this->izin();
        abort_unless($user->jabatans()->exists(), 404);
        // Pengelola non-admin hanya boleh mengatur ulang akun khusus jabatan (tanpa role lain)
        abort_if(! Auth::user()->isAdmin() && array_diff($user->roles_array, ['user']), 403, 'Akun ini memiliki role lain; kata sandinya hanya dapat diubah oleh admin.');
        $sandi = $this->sandiAcak();
        $user->forceFill(['password' => Hash::make($sandi), 'remember_token' => Str::random(60)])->save();

        return back()->with('success', 'Kata sandi '.$user->name.' telah diatur ulang.')
            ->with('akun_baru', ['nama' => $user->name, 'email' => $user->email, 'sandi' => $sandi, 'jabatan' => $user->jabatans()->pluck('nama')->join(', '), 'reset' => true]);
    }

    private function data(Request $request, ?Jabatan $jabatan = null): array
    {
        $v = $request->validate([
            'nama' => ['required', 'string', 'max:150', Rule::unique('jabatans', 'nama')->ignore($jabatan?->id)],
            'singkatan' => ['nullable', 'string', 'max:40'],
            'grup' => ['required', Rule::in(array_keys(Jabatan::GRUP))],
            'prodi_ids' => ['nullable', 'array'],
            'prodi_ids.*' => ['integer', 'exists:layanans,id'],
            'lab_ids' => ['nullable', 'array'],
            'lab_ids.*' => ['integer', 'exists:saranas,id'],
        ], ['nama.unique' => 'Nama jabatan sudah ada.', 'nama.required' => 'Nama jabatan wajib diisi.']);

        return [
            'nama' => $v['nama'],
            'singkatan' => $v['singkatan'] ?? null,
            'grup' => $v['grup'],
            'akses_penuh' => $request->boolean('akses_penuh'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function syncCakupan(Request $request, Jabatan $jabatan): void
    {
        $jabatan->prodi()->sync(array_map('intval', (array) $request->input('prodi_ids', [])));
        $jabatan->labs()->sync(array_map('intval', (array) $request->input('lab_ids', [])));
    }

    /** Kata sandi awal yang mudah dibaca: tanpa karakter mirip (0/O, 1/l/I) */
    private function sandiAcak(): string
    {
        $abc = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $s = '';
        for ($i = 0; $i < 10; $i++) {
            $s .= $abc[random_int(0, strlen($abc) - 1)];
        }

        return $s;
    }
}
