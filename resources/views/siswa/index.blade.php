@extends('layouts.app')

@section('title', 'Data Siswa - Sistem Informasi UKS')

@section('content')
<div class="card card-uks">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold">Data Siswa</h5>
            <small class="text-muted">Daftar siswa yang berkunjung ke UKS</small>
        </div>
        <a href="{{ route('siswa.create') }}" class="btn btn-uks btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Siswa
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Total Kunjungan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswaList as $index => $siswa)
                        <tr>
                            <td class="ps-3">{{ $siswaList->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $siswa->nama }}</td>
                            <td>{{ $siswa->kelas }}</td>
                            <td>{{ $siswa->jurusan }}</td>
                            <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $siswa->no_hp ?: '-' }}</td>
                            <td>
                                <span class="badge badge-uks-soft">{{ $siswa->kunjungan_count }} kunjungan</span>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-outline-primary btn-sm" title="Ubah">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $siswa->nama }}? Semua riwayat kunjungannya juga akan terhapus.');">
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
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($siswaList->hasPages())
        <div class="card-footer bg-white">
            {{ $siswaList->links() }}
        </div>
    @endif
</div>
@endsection
