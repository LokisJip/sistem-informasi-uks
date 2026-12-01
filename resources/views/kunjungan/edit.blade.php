@extends('layouts.app')

@section('title', 'Ubah Data Kunjungan - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Ubah Data Kunjungan</h5>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('kunjungan._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uks">
                    <i class="bi bi-save me-1"></i> Perbarui Kunjungan
                </button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
