@extends('layouts.app')

@section('title', 'Detail Siswa - Sistem Informasi UKS')

@section('content')
<div class="card card-uks mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Detail Data Siswa</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Ubah
            </a>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="text-muted small">Nama Lengkap</div>
                <div class="fw-semibold">{{ $siswa->nama }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Kelas</div>
                <div class="fw-semibold">{{ $siswa->kelas }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Jurusan</div>
                <div class="fw-semibold">{{ $siswa->jurusan }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Jenis Kelamin</div>
                <div class="fw-semibold">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">No. HP Siswa / Orang Tua</div>
                <div class="fw-semibold">{{ $siswa->no_hp ?: '-' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card card-uks">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Riwayat Kunjungan UKS ({{ $siswa->kunjungan->count() }})</h6>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-uks btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Catat Kunjungan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Tanggal Kunjungan</th>
                        <th>Keluhan</th>
                        <th>Obat Diberikan</th>
                        <th>Jumlah Obat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa->kunjungan as $item)
                        <tr>
                            <td class="ps-3">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->obat->nama_obat }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Siswa ini belum pernah berkunjung ke UKS.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
