<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $waktu = $request->query('waktu', 'aktif');

        $items = Agenda::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('judul', 'like', "%{$q}%")->orWhere('lokasi', 'like', "%{$q}%")))
            ->when(isset(Agenda::KATEGORI[$kategori]), fn ($w) => $w->where('kategori', $kategori))
            ->when($waktu === 'aktif', fn ($w) => $w->belumSelesai()->orderBy('tanggal_mulai')->orderBy('waktu_mulai'))
            ->when($waktu === 'selesai', fn ($w) => $w->sudahSelesai()->orderByDesc('tanggal_mulai'))
            ->when($waktu === 'draft', fn ($w) => $w->where('status', 'draft')->orderByDesc('tanggal_mulai'))
            ->when($waktu === 'semua', fn ($w) => $w->orderByDesc('tanggal_mulai'))
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'aktif' => Agenda::tampil()->belumSelesai()->count(),
            'bulan_ini' => Agenda::tampil()->whereBetween('tanggal_mulai', [now(Agenda::TZ)->startOfMonth()->toDateString(), now(Agenda::TZ)->endOfMonth()->toDateString()])->count(),
            'selesai' => Agenda::sudahSelesai()->count(),
            'draft' => Agenda::where('status', 'draft')->count(),
        ];

        return view('pages.agenda.index', compact('items', 'stats', 'q', 'kategori', 'waktu'));
    }

    public function create(): View
    {
        $agenda = new Agenda([
            'kategori' => 'Akademik', 'mode' => 'luring', 'status' => 'terbit',
            'tanggal_mulai' => now(Agenda::TZ)->addDay()->toDateString(),
            'penyelenggara' => 'Fakultas Sains dan Teknologi',
        ]);

        return view('pages.agenda.form', compact('agenda'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Agenda::uniqueSlug($data['judul']);
        $data['user_id'] = $request->user()?->id;
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('agenda', 'public');
        }

        $agenda = Agenda::create($data);

        return redirect()->route('agenda.edit', $agenda)
            ->with('success', $agenda->status === 'draft' ? 'Agenda disimpan sebagai draft.' : 'Agenda berhasil diterbitkan.');
    }

    public function edit(Agenda $agenda): View
    {
        return view('pages.agenda.form', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $this->validated($request);
        if ($data['judul'] !== $agenda->judul) {
            $data['slug'] = Agenda::uniqueSlug($data['judul'], $agenda->id);
        }
        if ($request->hasFile('poster')) {
            $this->deletePoster($agenda);
            $data['poster'] = $request->file('poster')->store('agenda', 'public');
        } elseif ($request->boolean('hapus_poster')) {
            $this->deletePoster($agenda);
            $data['poster'] = null;
        }

        $agenda->update($data);

        return redirect()->route('agenda.edit', $agenda)->with('success', 'Agenda berhasil disimpan.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $this->deletePoster($agenda);
        $agenda->delete();

        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:250'],
            'kategori' => ['required', Rule::in(array_keys(Agenda::KATEGORI))],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'mode' => ['required', Rule::in(array_keys(Agenda::MODE))],
            'lokasi' => ['nullable', 'required_unless:mode,daring', 'string', 'max:255'],
            'link_daring' => ['nullable', 'url:http,https', 'max:500'],
            'link_pendaftaran' => ['nullable', 'url:http,https', 'max:500'],
            'penyelenggara' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', Rule::in(['terbit', 'draft'])],
        ], [
            'judul.required' => 'Nama agenda wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'lokasi.required_unless' => 'Lokasi wajib diisi untuk agenda luring / hybrid.',
            'link_daring.url' => 'Link daring harus berupa tautan lengkap (https://...).',
            'link_pendaftaran.url' => 'Link pendaftaran harus berupa tautan lengkap (https://...).',
            'poster.max' => 'Ukuran poster maksimal 5 MB.',
        ]);
        $data += array_fill_keys(['ringkasan', 'deskripsi', 'tanggal_selesai', 'waktu_mulai', 'waktu_selesai', 'lokasi', 'link_daring', 'link_pendaftaran', 'penyelenggara', 'kontak'], null);

        if (! empty($data['waktu_selesai']) && empty($data['waktu_mulai'])) {
            throw ValidationException::withMessages(['waktu_mulai' => 'Isi jam mulai bila jam selesai diisi.']);
        }
        $sameDay = empty($data['tanggal_selesai']) || $data['tanggal_selesai'] === $data['tanggal_mulai'];
        if ($sameDay && ! empty($data['waktu_selesai']) && $data['waktu_selesai'] <= $data['waktu_mulai']) {
            throw ValidationException::withMessages(['waktu_selesai' => 'Jam selesai harus setelah jam mulai.']);
        }
        if (in_array($data['mode'], ['daring', 'hybrid'], true) && empty($data['link_daring']) && $data['mode'] === 'daring' && empty($data['link_pendaftaran'])) {
            throw ValidationException::withMessages(['link_daring' => 'Agenda daring memerlukan link daring (Zoom/Meet) atau link pendaftaran.']);
        }

        unset($data['poster']);
        $data['tanggal_selesai'] = $sameDay ? null : $data['tanggal_selesai'];
        $data['is_penting'] = $request->boolean('is_penting');
        if ($data['mode'] === 'luring') {
            $data['link_daring'] = null;
        }

        return $data;
    }

    private function deletePoster(Agenda $agenda): void
    {
        if ($agenda->poster && Storage::disk('public')->exists($agenda->poster)) {
            Storage::disk('public')->delete($agenda->poster);
        }
    }
}
