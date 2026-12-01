@extends('layouts.app')

@section('title', 'Data Kunjungan UKS - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold">Data Kunjungan Siswa & Pemberian Obat</h5>
            <small class="text-muted">Riwayat siswa yang berkunjung ke UKS beserta keluhan dan obat yang diberikan</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kunjungan.export.pdf') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-filetype-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('kunjungan.export.excel') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-uks btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kunjungan
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Obat Diberikan</th>
                        <th>Jumlah Obat</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganList as $index => $kunjungan)
                        <tr>
                            <td class="ps-3">{{ $kunjunganList->firstItem() + $index }}</td>
                            <td class="text-nowrap">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('siswa.show', $kunjungan->siswa) }}" class="text-decoration-none fw-semibold">
                                    {{ $kunjungan->siswa->nama }}
                                </a>
                            </td>
                            <td>{{ $kunjungan->siswa->kelas }}</td>
                            <td>{{ $kunjungan->keluhan }}</td>
                            <td>
                                <a href="{{ route('obat.show', $kunjungan->obat) }}" class="text-decoration-none">
                                    {{ $kunjungan->obat->nama_obat }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-uks-soft">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</span>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('kunjungan.show', $kunjungan) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-outline-primary btn-sm" title="Ubah">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <form action="{{ route('kunjungan.destroy', $kunjungan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data kunjungan ini? Stok obat akan dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data kunjungan UKS.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($kunjunganList->hasPages())
        <div class="card-footer bg-white">
            {{ $kunjunganList->links() }}
        </div>
    @endif
</div>
@endsection
