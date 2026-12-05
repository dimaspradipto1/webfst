@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Sarana & Fasilitas</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sarana.index') }}">Sarana & Fasilitas</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<form action="{{ route('sarana.update', $sarana->id) }}" method="POST" enctype="multipart/form-data" id="saranaForm">
    @csrf
    @method('PUT')
    @include('pages.sarana._form', ['sarana' => $sarana])

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('sarana.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <a href="{{ $sarana->detail_url }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Detail</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
    </div>
</form>
@endsection
