@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Visi, Misi, Tujuan &amp; Sasaran</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Visi &amp; Misi</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('visimisi.store') }}" method="POST" id="vmForm">
    @csrf
    <div class="row g-4">
        {{-- ── Editor ── --}}
        <div class="col-xl-7">
            <div class="vm-tip mb-3">
                <i class="bi bi-lightbulb-fill"></i>
                <div>Satu kotak = satu poin. Gunakan tombol <i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i> untuk mengatur urutan, lalu klik <strong>Simpan Perubahan</strong>. Kotak yang dikosongkan tidak akan disimpan.</div>
            </div>

            @foreach ($sections as $tipe => $sec)
                @php $old = old($tipe, $sec['items']); @endphp
                <div class="card vm-card mb-3" data-section="{{ $tipe }}">
                    <div class="vm-card-head">
                        <span class="vm-pill"><i class="bi {{ $sec['icon'] }}"></i>{{ $sec['label'] }}</span>
                        <span class="vm-count" data-count>{{ count($old) }} poin</span>
                        <small class="vm-hint d-none d-md-inline">{{ $sec['hint'] }}</small>
                        <button type="button" class="btn btn-sm vm-add ms-auto" data-add>
                            <i class="bi bi-plus-lg me-1"></i>Tambah Poin
                        </button>
                    </div>
                    <div class="card-body pt-3 pb-2">
                        <div class="vm-list" data-list>
                            @foreach ($old as $isi)
                                <div class="vm-row" data-row>
                                    <span class="vm-no" data-no></span>
                                    <textarea name="{{ $tipe }}[]" rows="2" class="form-control vm-input" placeholder="Tulis poin {{ strtolower($sec['label']) }}...">{{ $isi }}</textarea>
                                    <div class="vm-tools">
                                        <button type="button" class="btn btn-light btn-sm" data-up title="Naikkan"><i class="bi bi-arrow-up"></i></button>
                                        <button type="button" class="btn btn-light btn-sm" data-down title="Turunkan"><i class="bi bi-arrow-down"></i></button>
                                        <button type="button" class="btn btn-light btn-sm text-danger" data-del title="Hapus"><i class="bi bi-trash3"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="vm-empty" data-empty @if(count($old)) hidden @endif>Belum ada poin — klik <strong>Tambah Poin</strong>.</p>
                    </div>
                </div>
            @endforeach

            <div class="vm-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <a href="{{ route('homepage.visi-misi') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman</a>
                <button type="submit" class="btn vm-save ms-auto"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </div>

        {{-- ── Pratinjau langsung ── --}}
        <div class="col-xl-5">
            <div class="vm-preview-wrap">
                <div class="vm-preview-title"><i class="bi bi-display me-1"></i> Pratinjau Langsung <small>(tampilan di website)</small></div>
                @include('layouts.frontend.partials.visi-misi-stage', ['sections' => $sections, 'compact' => true, 'intro' => false])
            </div>
        </div>
    </div>
</form>

<template id="vmRowTpl">
    <div class="vm-row" data-row>
        <span class="vm-no" data-no></span>
        <textarea rows="2" class="form-control vm-input"></textarea>
        <div class="vm-tools">
            <button type="button" class="btn btn-light btn-sm" data-up title="Naikkan"><i class="bi bi-arrow-up"></i></button>
            <button type="button" class="btn btn-light btn-sm" data-down title="Turunkan"><i class="bi bi-arrow-down"></i></button>
            <button type="button" class="btn btn-light btn-sm text-danger" data-del title="Hapus"><i class="bi bi-trash3"></i></button>
        </div>
    </div>
</template>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/visi-misi.css') }}?v={{ @filemtime(public_path('frontend/css/visi-misi.css')) }}">
<style>
    .vm-tip { display: flex; gap: 10px; align-items: flex-start; padding: 12px 16px; border-radius: 12px;
              background: #fff8d6; border: 1px solid #f5dd6b; color: #5c4a00; font-size: 14px; }
    .vm-tip > i { color: #c9a400; font-size: 18px; margin-top: 1px; }
    .vm-tip .bi-arrow-up, .vm-tip .bi-arrow-down { font-size: 12px; }

    .vm-card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(16,24,40,.06); overflow: hidden; }
    .vm-card-head { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 12px 16px;
                    background: linear-gradient(90deg, #9f1521, #7a0f19); }
    .vm-pill { background: #FED802; color: #3b0a0f; font-weight: 800; font-size: 12px; letter-spacing: 1px;
               text-transform: uppercase; padding: 5px 14px; border-radius: 999px; }
    .vm-pill i { margin-right: 6px; }
    .vm-count { color: #fff; font-weight: 600; font-size: 13px; background: rgba(255,255,255,.15);
                padding: 3px 10px; border-radius: 999px; }
    .vm-hint { color: rgba(255,255,255,.75); }
    .vm-add { background: #fff; color: #9f1521; font-weight: 600; border-radius: 8px; }
    .vm-add:hover { background: #FED802; color: #3b0a0f; }

    .vm-row { display: flex; gap: 10px; align-items: flex-start; padding: 8px 0; border-bottom: 1px dashed #e5e7eb; }
    .vm-row:last-child { border-bottom: 0; }
    .vm-no { flex: 0 0 30px; height: 30px; margin-top: 4px; border-radius: 8px; display: grid; place-items: center;
             background: #fdeaec; color: #9f1521; font-weight: 800; font-size: 13px; }
    .vm-input { resize: vertical; min-height: 62px; font-size: 14px; }
    .vm-input:focus { border-color: #9f1521; box-shadow: 0 0 0 .2rem rgba(159,21,33,.15); }
    .vm-tools { display: flex; flex-direction: column; gap: 4px; }
    .vm-tools .btn { padding: 2px 8px; line-height: 1.3; border: 1px solid #e5e7eb; }
    .vm-row.vm-flash { animation: vmFlash .6s ease; }
    @keyframes vmFlash { from { background: #fff8d6; } to { background: transparent; } }
    .vm-empty { text-align: center; color: #9ca3af; font-style: italic; margin: 6px 0 10px; font-size: 14px; }

    .vm-actions { position: sticky; bottom: 0; z-index: 5; display: flex; gap: 8px; flex-wrap: wrap;
                  background: #fff; padding: 12px 16px; border-radius: 14px; box-shadow: 0 -4px 18px rgba(16,24,40,.08); }
    .vm-save { background: #9f1521; border-color: #9f1521; color: #fff; font-weight: 700; padding-left: 22px; padding-right: 22px; }
    .vm-save:hover { background: #7a0f19; color: #fff; }

    .vm-preview-wrap { position: sticky; top: 80px; }
    .vm-preview-title { font-weight: 700; color: #9f1521; margin-bottom: 8px; }
    .vm-preview-title small { color: #6b7280; font-weight: 400; }
    .vm-preview-wrap .vmx-stage { max-height: calc(100vh - 140px); overflow-y: auto; }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var form = document.getElementById('vmForm');
    var tpl = document.getElementById('vmRowTpl');
    var preview = document.getElementById('vmxPreview');

    function autoSize(ta) { ta.style.height = 'auto'; ta.style.height = (ta.scrollHeight + 2) + 'px'; }

    function renderPreview(card) {
        var tipe = card.dataset.section;
        var box = preview && preview.querySelector('[data-vmx-section="' + tipe + '"] [data-vmx-box]');
        if (!box) return;
        var items = Array.prototype.map.call(card.querySelectorAll('.vm-input'), function (t) { return t.value.trim(); })
            .filter(Boolean);
        box.innerHTML = '';
        if (!items.length) {
            var p = document.createElement('p'); p.className = 'vmx-empty'; p.textContent = 'Belum ada poin.'; box.appendChild(p);
        } else if (tipe === 'visi') {
            items.forEach(function (t) { var p = document.createElement('p'); p.className = 'vmx-visi'; p.textContent = t; box.appendChild(p); });
        } else {
            var ol = document.createElement('ol'); ol.className = 'vmx-list';
            items.forEach(function (t) { var li = document.createElement('li'); li.textContent = t; ol.appendChild(li); });
            box.appendChild(ol);
        }
    }

    function refresh(card) {
        var rows = card.querySelectorAll('[data-row]');
        rows.forEach(function (r, i) {
            r.querySelector('[data-no]').textContent = i + 1;
            r.querySelector('[data-up]').disabled = i === 0;
            r.querySelector('[data-down]').disabled = i === rows.length - 1;
        });
        card.querySelector('[data-count]').textContent = rows.length + ' poin';
        card.querySelector('[data-empty]').hidden = rows.length > 0;
        renderPreview(card);
    }

    document.querySelectorAll('.vm-card').forEach(function (card) {
        var list = card.querySelector('[data-list]');
        var tipe = card.dataset.section;

        card.querySelector('[data-add]').addEventListener('click', function () {
            var row = tpl.content.firstElementChild.cloneNode(true);
            var ta = row.querySelector('textarea');
            ta.name = tipe + '[]';
            ta.placeholder = 'Tulis poin ' + tipe + '...';
            list.appendChild(row);
            refresh(card);
            ta.focus();
        });

        list.addEventListener('click', function (e) {
            var btn = e.target.closest('button'); if (!btn) return;
            var row = btn.closest('[data-row]');
            if (btn.hasAttribute('data-del')) {
                var ta = row.querySelector('textarea');
                if (!ta.value.trim()) { row.remove(); return; }
                swalConfirm('Hapus poin ini?', { text: 'Perubahan tersimpan setelah Anda menekan tombol Simpan.' }).then(function (ok) { if (ok) row.remove(); });
            } else if (btn.hasAttribute('data-up') && row.previousElementSibling) {
                list.insertBefore(row, row.previousElementSibling);
            } else if (btn.hasAttribute('data-down') && row.nextElementSibling) {
                list.insertBefore(row.nextElementSibling, row);
            } else { return; }
            if (row.isConnected) { row.classList.remove('vm-flash'); void row.offsetWidth; row.classList.add('vm-flash'); }
            refresh(card);
        });

        list.addEventListener('input', function (e) {
            if (e.target.matches('textarea')) { autoSize(e.target); renderPreview(card); }
        });

        card.querySelectorAll('textarea').forEach(autoSize);
        refresh(card);
    });
})();
</script>
@endpush
