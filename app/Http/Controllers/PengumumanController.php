<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $status = $request->query('status');

        $items = Pengumuman::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('judul', 'like', "%{$q}%")->orWhere('ringkasan', 'like', "%{$q}%")))
            ->when(isset(Pengumuman::KATEGORI[$kategori]), fn ($w) => $w->where('kategori', $kategori))
            ->when($status === 'terbit', fn ($w) => $w->where('status', 'terbit')->aktif())
            ->when($status === 'draft', fn ($w) => $w->where('status', 'draft'))
            ->when($status === 'berakhir', fn ($w) => $w->whereDate('berlaku_hingga', '<', today()))
            ->when($status === 'terjadwal', fn ($w) => $w->where('status', 'terbit')->where('terbit_at', '>', now()))
            ->urut()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Pengumuman::count(),
            'terbit' => Pengumuman::tampil()->aktif()->count(),
            'draft' => Pengumuman::where('status', 'draft')->count(),
            'penting' => Pengumuman::tampil()->aktif()->where('is_penting', true)->count(),
        ];

        return view('pages.pengumuman.index', compact('items', 'stats', 'q', 'kategori', 'status'));
    }

    public function create(): View
    {
        $pengumuman = new Pengumuman(['kategori' => 'Akademik', 'status' => 'terbit', 'terbit_at' => now()]);

        return view('pages.pengumuman.form', compact('pengumuman'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Pengumuman::uniqueSlug($data['judul']);
        $data['user_id'] = $request->user()?->id;

        $pengumuman = Pengumuman::create($data);

        return redirect()->route('pengumuman.edit', $pengumuman)
            ->with('success', $pengumuman->status === 'draft' ? 'Pengumuman disimpan sebagai draft.' : 'Pengumuman berhasil diterbitkan.');
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('pages.pengumuman.form', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $data = $this->validated($request);
        if ($data['judul'] !== $pengumuman->judul) {
            $data['slug'] = Pengumuman::uniqueSlug($data['judul'], $pengumuman->id);
        }
        $pengumuman->update($data);

        return redirect()->route('pengumuman.edit', $pengumuman)->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:250'],
            'kategori' => ['required', Rule::in(array_keys(Pengumuman::KATEGORI))],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi' => ['nullable', 'string'],
            'lampiran_url' => ['nullable', 'url:http,https', 'max:500'],
            'lampiran_label' => ['nullable', 'string', 'max:120'],
            'terbit_at' => ['nullable', 'date'],
            'berlaku_hingga' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['terbit', 'draft'])],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'lampiran_url.url' => 'Link lampiran harus berupa tautan lengkap, contoh: https://drive.google.com/...',
            'ringkasan.max' => 'Ringkasan maksimal 300 karakter.',
        ]);
        $data += array_fill_keys(['ringkasan', 'isi', 'lampiran_url', 'lampiran_label', 'terbit_at', 'berlaku_hingga'], null);

        // input tanggal/jam dari admin dalam WIB → simpan dalam zona waktu aplikasi
        $terbit = ! empty($data['terbit_at']) ? Carbon::parse($data['terbit_at'], self::TZ) : now(self::TZ);
        $data['terbit_at'] = $terbit->setTimezone(config('app.timezone'));

        if (! empty($data['berlaku_hingga']) && Carbon::parse($data['berlaku_hingga'])->lt($terbit->copy()->startOfDay())) {
            throw \Illuminate\Validation\ValidationException::withMessages(['berlaku_hingga' => 'Tanggal "Berlaku hingga" tidak boleh sebelum tanggal terbit.']);
        }

        $data['is_penting'] = $request->boolean('is_penting');
        $data['lampiran_label'] = $data['lampiran_url'] ? ($data['lampiran_label'] ?: null) : null;

        return $data;
    }
}
