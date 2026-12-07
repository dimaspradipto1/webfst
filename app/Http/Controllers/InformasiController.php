<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Halaman publik Pengumuman & Agenda.
 */
class InformasiController extends Controller
{
    public function pengumuman(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $arsip = $request->boolean('arsip');

        $items = Pengumuman::tampil()
            ->when(! $arsip, fn ($w) => $w->aktif())
            ->when($arsip, fn ($w) => $w->whereDate('berlaku_hingga', '<', today()))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('judul', 'like', "%{$q}%")->orWhere('ringkasan', 'like', "%{$q}%")->orWhere('isi', 'like', "%{$q}%")))
            ->when(isset(Pengumuman::KATEGORI[$kategori]), fn ($w) => $w->where('kategori', $kategori))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        $counts = Pengumuman::tampil()->aktif()->selectRaw('kategori, COUNT(*) as n')->groupBy('kategori')->pluck('n', 'kategori');
        $agendaTerdekat = Agenda::tampil()->belumSelesai()->orderBy('tanggal_mulai')->orderBy('waktu_mulai')->take(4)->get();

        return view('layouts.frontend.pengumuman', compact('items', 'q', 'kategori', 'arsip', 'counts', 'agendaTerdekat'));
    }

    public function pengumumanDetail(Request $request, string $slug): View
    {
        $pengumuman = Pengumuman::where('slug', $slug)->firstOrFail();
        $preview = ! $this->isPublic($pengumuman);
        abort_if($preview && ! $request->user(), 404);

        if (! $preview) {
            $pengumuman->increment('dilihat');
        }

        $lainnya = Pengumuman::tampil()->aktif()->where('id', '!=', $pengumuman->id)->urut()->take(5)->get();

        return view('layouts.frontend.pengumuman-detail', compact('pengumuman', 'lainnya', 'preview'));
    }

    public function agenda(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $tab = in_array($request->query('tab'), ['mendatang', 'selesai'], true) ? $request->query('tab') : 'mendatang';

        $base = Agenda::tampil()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('judul', 'like', "%{$q}%")->orWhere('lokasi', 'like', "%{$q}%")->orWhere('ringkasan', 'like', "%{$q}%")))
            ->when(isset(Agenda::KATEGORI[$kategori]), fn ($w) => $w->where('kategori', $kategori));

        $items = (clone $base)
            ->when($tab === 'mendatang', fn ($w) => $w->belumSelesai()->orderBy('tanggal_mulai')->orderBy('waktu_mulai'))
            ->when($tab === 'selesai', fn ($w) => $w->sudahSelesai()->orderByDesc('tanggal_mulai'))
            ->paginate(9)
            ->withQueryString();

        $jumlah = [
            'mendatang' => (clone $base)->belumSelesai()->count(),
            'selesai' => (clone $base)->sudahSelesai()->count(),
        ];
        $berlangsung = Agenda::tampil()->belumSelesai()->get()->filter(fn ($a) => $a->status_waktu === 'berlangsung')->values();

        return view('layouts.frontend.agenda', compact('items', 'q', 'kategori', 'tab', 'jumlah', 'berlangsung'));
    }

    public function agendaDetail(Request $request, string $slug): View
    {
        $agenda = Agenda::where('slug', $slug)->firstOrFail();
        $preview = $agenda->status !== 'terbit';
        abort_if($preview && ! $request->user(), 404);

        if (! $preview) {
            $agenda->increment('dilihat');
        }

        $lainnya = Agenda::tampil()->belumSelesai()->where('id', '!=', $agenda->id)->orderBy('tanggal_mulai')->take(4)->get();

        return view('layouts.frontend.agenda-detail', compact('agenda', 'lainnya', 'preview'));
    }

    public function agendaIcs(string $slug): Response
    {
        $agenda = Agenda::tampil()->where('slug', $slug)->firstOrFail();

        return response($agenda->toIcs(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="agenda-'.$agenda->slug.'.ics"',
        ]);
    }

    private function isPublic(Pengumuman $p): bool
    {
        return $p->status === 'terbit' && (! $p->terbit_at || $p->terbit_at->lte(now()));
    }
}
