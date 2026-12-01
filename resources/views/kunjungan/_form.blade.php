@php
    $defaultTanggal = old(
        'tanggal_kunjungan',
        isset($kunjungan) && $kunjungan->tanggal_kunjungan
            ? $kunjungan->tanggal_kunjungan->format('Y-m-d')
            : now()->format('Y-m-d')
    );
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="siswa_id" class="form-label fw-semibold">Siswa yang Berkunjung <span class="text-danger">*</span></label>
        <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach ($siswaList as $siswa)
                <option value="{{ $siswa->id }}" {{ (string) old('siswa_id', $kunjungan->siswa_id ?? '') === (string) $siswa->id ? 'selected' : '' }}>
                    {{ $siswa->nama }} ({{ $siswa->kelas }} - {{ $siswa->jurusan }})
                </option>
            @endforeach
        </select>
        @error('siswa_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_kunjungan" class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
               class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
               value="{{ $defaultTanggal }}" required>
        @error('tanggal_kunjungan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="obat_id" class="form-label fw-semibold">Obat yang Diberikan <span class="text-danger">*</span></label>
        <select name="obat_id" id="obat_id" class="form-select @error('obat_id') is-invalid @enderror" required>
            <option value="">-- Pilih Obat --</option>
            @foreach ($obatList as $obat)
                <option value="{{ $obat->id }}" {{ (string) old('obat_id', $kunjungan->obat_id ?? '') === (string) $obat->id ? 'selected' : '' }}>
                    {{ $obat->nama_obat }} ({{ $obat->kategori }} - Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="jumlah_obat" class="form-label fw-semibold">Jumlah Obat <span class="text-danger">*</span></label>
        <input type="number" name="jumlah_obat" id="jumlah_obat" min="1"
               class="form-control @error('jumlah_obat') is-invalid @enderror"
               value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}" required>
        @error('jumlah_obat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="keluhan" class="form-label fw-semibold">Keluhan Siswa <span class="text-danger">*</span></label>
        <input type="text" name="keluhan" id="keluhan" class="form-control @error('keluhan') is-invalid @enderror"
               value="{{ old('keluhan', $kunjungan->keluhan ?? '') }}" placeholder="Contoh: Demam ringan dan pusing" required>
        @error('keluhan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
