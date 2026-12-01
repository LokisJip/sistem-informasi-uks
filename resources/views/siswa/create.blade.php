@extends('layouts.app')

@section('title', 'Tambah Data Siswa - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Tambah Data Siswa</h5>
        <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            @include('siswa._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uks">
                    <i class="bi bi-save me-1"></i> Simpan Data
                </button>
                <a href="{{ route('siswa.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
