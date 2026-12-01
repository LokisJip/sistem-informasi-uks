@extends('layouts.app')

@section('title', 'Detail Obat - Sistem Informasi UKS')

@section('content')
<div class="card card-uks mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Detail Data Obat</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('obat.edit', $obat) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Ubah
            </a>
            <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="text-muted small">Nama Obat</div>
                <div class="fw-semibold">{{ $obat->nama_obat }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Kategori</div>
                <div class="fw-semibold">{{ $obat->kategori }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Jumlah Stok</div>
                <div class="fw-semibold">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Tanggal Kadaluarsa</div>
                <div class="fw-semibold">{{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card card-uks">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Riwayat Pemberian Obat ({{ $obat->kunjungan->count() }})</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Tanggal Kunjungan</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Jumlah Obat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obat->kunjungan as $item)
                        <tr>
                            <td class="ps-3">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $item->siswa->nama }}</td>
                            <td>{{ $item->siswa->kelas }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $obat->satuan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Obat ini belum pernah diberikan pada kunjungan siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
