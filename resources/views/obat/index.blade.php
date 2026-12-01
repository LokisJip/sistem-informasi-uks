@extends('layouts.app')

@section('title', 'Data Obat - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold">Data Obat & Perlengkapan P3K</h5>
            <small class="text-muted">Daftar obat dan perlengkapan P3K yang tersedia di UKS</small>
        </div>
        <a href="{{ route('obat.create') }}" class="btn btn-uks btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Obat
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Digunakan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obatList as $index => $obat)
                        <tr>
                            <td class="ps-3">{{ $obatList->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->kategori }}</td>
                            <td>
                                <span class="badge {{ $obat->jumlah_stok > 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $obat->jumlah_stok }} {{ $obat->satuan }}
                                </span>
                            </td>
                            <td>{{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-uks-soft">{{ $obat->kunjungan_count }} kali</span>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('obat.show', $obat) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-outline-primary btn-sm" title="Ubah">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <form action="{{ route('obat.destroy', $obat) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data obat {{ $obat->nama_obat }}? Riwayat kunjungan terkait juga akan terhapus.');">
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
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($obatList->hasPages())
        <div class="card-footer bg-white">
            {{ $obatList->links() }}
        </div>
    @endif
</div>
@endsection
