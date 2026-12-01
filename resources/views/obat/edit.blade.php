@extends('layouts.app')

@section('title', 'Ubah Data Obat - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Ubah Data Obat</h5>
        <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.update', $obat) }}" method="POST">
            @csrf
            @method('PUT')
            @include('obat._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uks">
                    <i class="bi bi-save me-1"></i> Perbarui Data
                </button>
                <a href="{{ route('obat.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
