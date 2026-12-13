{{-- Header lab + tab navigasi. Variabel: $sarana, $labs (opsional), $aktif (profil|jadwal|inventaris|edit) --}}
<div class="lb-head">
    <span class="lb-ic"><i class="bi {{ $sarana->icon ?: 'bi-cpu' }}"></i></span>
    <div class="me-auto">
        <h2>{{ $sarana->nama }}</h2>
        <small>
            {{ $sarana->lokasi ?: 'Lokasi belum diisi' }}{{ $sarana->kapasitas ? ' · Kapasitas ' . $sarana->kapasitas . ' orang' : '' }}
            · @if ($sarana->bisa_dipinjam)<span class="text-success fw-semibold"><i class="bi bi-unlock"></i> Menerima peminjaman</span>@else<span><i class="bi bi-lock"></i> Tidak menerima peminjaman</span>@endif
        </small>
    </div>
    @if (isset($labs) && $labs->count() > 1)
        <select class="form-select form-select-sm lb-switch" onchange="location.href=this.value" aria-label="Pindah laboratorium">
            @foreach ($labs as $l)
                <option value="{{ route('lab.' . $aktif, $l) }}" @selected($l->id === $sarana->id)>{{ $l->nama }}</option>
            @endforeach
        </select>
    @endif
</div>
<nav class="lb-tabs">
    <a href="{{ route('lab.profil', $sarana) }}" class="{{ $aktif === 'profil' ? 'active' : '' }}"><i class="bi bi-card-image me-1"></i>Profil &amp; Galeri</a>
    <a href="{{ route('lab.jadwal', $sarana) }}" class="{{ $aktif === 'jadwal' ? 'active' : '' }}"><i class="bi bi-calendar-week me-1"></i>Jadwal Praktikum</a>
    <a href="{{ route('lab.inventaris', $sarana) }}" class="{{ $aktif === 'inventaris' ? 'active' : '' }}"><i class="bi bi-box-seam me-1"></i>Inventaris</a>
    <a href="{{ route('lab.peminjaman', ['lab' => $sarana->id]) }}"><i class="bi bi-door-open me-1"></i>Peminjaman</a>
    <a href="{{ route('lab.edit', $sarana) }}" class="{{ $aktif === 'edit' ? 'active' : '' }}"><i class="bi bi-gear me-1"></i>Pengaturan</a>
    <a href="{{ $sarana->detail_url }}" target="_blank" class="ms-auto"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Website</a>
</nav>
