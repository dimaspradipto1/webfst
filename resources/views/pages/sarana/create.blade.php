@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Tambah Sarana & Fasilitas</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sarana.index') }}">Sarana & Fasilitas</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<form action="{{ route('sarana.store') }}" method="POST" enctype="multipart/form-data" id="saranaForm">
    @csrf

    @include('pages.sarana._form', ['sarana' => null])

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('sarana.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Sarana</button>
    </div>
</form>
@endsection
