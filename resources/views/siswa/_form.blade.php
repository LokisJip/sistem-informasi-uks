<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $siswa->nama ?? '') }}" placeholder="Contoh: Ahmad Fauzan" required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="kelas" class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
        <input type="text" name="kelas" id="kelas" class="form-control @error('kelas') is-invalid @enderror"
               value="{{ old('kelas', $siswa->kelas ?? '') }}" placeholder="Contoh: XI PPLG 1" required>
        @error('kelas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="jurusan" class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
        <input type="text" name="jurusan" id="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
               value="{{ old('jurusan', $siswa->jurusan ?? '') }}" placeholder="Contoh: PPLG" required>
        @error('jurusan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
        </select>
        @error('jenis_kelamin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="no_hp" class="form-label fw-semibold">No. HP Siswa / Orang Tua</label>
        <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
               value="{{ old('no_hp', $siswa->no_hp ?? '') }}" placeholder="Contoh: 081234567890">
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
