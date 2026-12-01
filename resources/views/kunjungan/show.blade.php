@extends('layouts.app')

@section('title', 'Detail Kunjungan - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Detail Data Kunjungan</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Ubah
            </a>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="text-muted small">Tanggal Kunjungan</div>
                <div class="fw-semibold">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Siswa yang Berkunjung</div>
                <div class="fw-semibold">{{ $kunjungan->siswa->nama }}</div>
                <div class="small text-muted">{{ $kunjungan->siswa->kelas }} - {{ $kunjungan->siswa->jurusan }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Obat yang Diberikan</div>
                <div class="fw-semibold">{{ $kunjungan->obat->nama_obat }} ({{ $kunjungan->obat->kategori }})</div>
                <div class="small text-muted">Jumlah: {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Keluhan Siswa</div>
                <div class="fw-semibold">{{ $kunjungan->keluhan }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
