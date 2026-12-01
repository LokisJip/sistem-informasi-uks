<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_obat" class="form-label fw-semibold">Nama Obat / Perlengkapan <span class="text-danger">*</span></label>
        <input type="text" name="nama_obat" id="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror"
               value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" placeholder="Contoh: Paracetamol" required>
        @error('nama_obat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <input type="text" name="kategori" id="kategori" list="kategori-options"
               class="form-control @error('kategori') is-invalid @enderror"
               value="{{ old('kategori', $obat->kategori ?? '') }}" placeholder="Contoh: Obat Demam" required>
        <datalist id="kategori-options">
            <option value="Obat Demam">
            <option value="Obat Maag">
            <option value="Obat Luar">
            <option value="Perlengkapan P3K">
        </datalist>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="jumlah_stok" class="form-label fw-semibold">Jumlah Stok <span class="text-danger">*</span></label>
        <input type="number" name="jumlah_stok" id="jumlah_stok" min="0"
               class="form-control @error('jumlah_stok') is-invalid @enderror"
               value="{{ old('jumlah_stok', $obat->jumlah_stok ?? 0) }}" required>
        @error('jumlah_stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="satuan" class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="satuan" id="satuan" class="form-control @error('satuan') is-invalid @enderror"
               value="{{ old('satuan', $obat->satuan ?? '') }}" placeholder="Contoh: tablet, pcs, botol" required>
        @error('satuan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tanggal_kadaluarsa" class="form-label fw-semibold">Tanggal Kadaluarsa <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa"
               class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror"
               value="{{ old('tanggal_kadaluarsa', isset($obat) && $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('Y-m-d') : '') }}" required>
        @error('tanggal_kadaluarsa')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
