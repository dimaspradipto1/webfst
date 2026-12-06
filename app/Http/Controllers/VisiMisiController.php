<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisiMisiController extends Controller
{
    /**
     * Satu halaman editor untuk Visi, Misi, Tujuan & Sasaran.
     */
    public function index(): View
    {
        $grouped = VisiMisi::orderBy('urutan')->orderBy('id')->get()->groupBy('tipe');

        $sections = [];
        foreach (VisiMisi::SECTIONS as $tipe => $meta) {
            $sections[$tipe] = $meta + [
                'items' => ($grouped[$tipe] ?? collect())->pluck('isi')->all(),
            ];
        }

        return view('pages.visimisi.index', compact('sections'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('visimisi.index');
    }

    /**
     * Simpan seluruh poin sekaligus; urutan mengikuti posisi di form.
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(VisiMisi::SECTIONS) as $tipe) {
            $rules[$tipe] = ['nullable', 'array', 'max:30'];
            $rules[$tipe.'.*'] = ['nullable', 'string', 'max:2000'];
        }
        $validated = $request->validate($rules, [
            '*.*.max' => 'Setiap poin maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            foreach (array_keys(VisiMisi::SECTIONS) as $tipe) {
                $poin = collect($validated[$tipe] ?? [])
                    ->map(fn ($v) => trim((string) $v))
                    ->filter()
                    ->values();

                VisiMisi::where('tipe', $tipe)->delete();

                foreach ($poin as $i => $isi) {
                    VisiMisi::create(['tipe' => $tipe, 'isi' => $isi, 'urutan' => $i + 1]);
                }
            }
        });

        return redirect()->route('visimisi.index')
            ->with('success', 'Visi, Misi, Tujuan & Sasaran berhasil disimpan.');
    }

    public function edit(VisiMisi $visimisi): RedirectResponse
    {
        return redirect()->route('visimisi.index');
    }

    public function update(Request $request, VisiMisi $visimisi): RedirectResponse
    {
        return $this->store($request);
    }

    public function destroy(VisiMisi $visimisi): RedirectResponse
    {
        return redirect()->route('visimisi.index');
    }
}
