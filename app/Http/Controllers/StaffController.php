<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staffs = Staff::orderBy('urutan')->orderBy('id')->get();

        return view('pages.staff.index', compact('staffs'));
    }

    public function create(): View
    {
        $staff = new Staff(['urutan' => (int) Staff::max('urutan') + 1, 'is_active' => true]);

        return view('pages.staff.form', compact('staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('staff', 'public');
        }
        $staff = Staff::create($data);

        return redirect()->route('staff.edit', $staff)->with('success', 'Data staf berhasil ditambahkan.');
    }

    public function edit(Staff $staff): View
    {
        return view('pages.staff.form', compact('staff'));
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($staff);
            $data['foto'] = $request->file('foto')->store('staff', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deleteFoto($staff);
            $data['foto'] = null;
        }

        $staff->update($data);

        return redirect()->route('staff.edit', $staff)->with('success', 'Data staf berhasil disimpan.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $this->deleteFoto($staff);
        $staff->delete();

        // lepaskan kotak bagan yang mengarah ke staf ini
        if ($struktur = StrukturOrganisasi::first()) {
            $struktur->hotspots = collect($struktur->hotspots ?? [])
                ->reject(fn ($h) => ($h['ref'] ?? '') === 'staff:'.$staff->id)->values()->all();
            $struktur->save();
        }

        return redirect()->route('staff.index')->with('success', 'Data staf berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:500'],
            'unit' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'nama.required' => 'Nama staf wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 20 MB.',
        ]);

        unset($data['foto']);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function deleteFoto(Staff $staff): void
    {
        if ($staff->foto && Storage::disk('public')->exists($staff->foto)) {
            Storage::disk('public')->delete($staff->foto);
        }
    }
}
