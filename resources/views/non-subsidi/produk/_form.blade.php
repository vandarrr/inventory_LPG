
<div class="row">

    {{-- Kode Produk --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Kode Produk <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="kode_produk"
               class="form-control @error('kode_produk') is-invalid @enderror"
               value="{{ old('kode_produk', $produk->kode_produk ?? '') }}"
               placeholder="Contoh: NS-LPG-005"
               required>

        @error('kode_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama Produk --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Nama Produk <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="nama_produk"
               class="form-control @error('nama_produk') is-invalid @enderror"
               value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
               placeholder="Contoh: LPG Non-Subsidi 5 Kg"
               required>

        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Ukuran LPG --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Ukuran LPG (Kg) <span class="text-danger">*</span>
        </label>

        <input type="number"
               name="ukuran_kg"
               min="1"
               class="form-control @error('ukuran_kg') is-invalid @enderror"
               value="{{ old('ukuran_kg', $produk->ukuran_kg ?? '') }}"
               placeholder="Contoh: 5"
               required>

        @error('ukuran_kg')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Lead Time --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Lead Time (Hari) <span class="text-danger">*</span>
        </label>

        <input type="number"
               name="lead_time_hari"
               min="0"
               step="1"
               class="form-control @error('lead_time_hari') is-invalid @enderror"
               value="{{ old('lead_time_hari', $produk->lead_time_hari ?? 0) }}"
               placeholder="Contoh: 5"
               required>

        @error('lead_time_hari')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <small class="text-muted">
            Perkiraan waktu tunggu pasokan dalam satuan hari.
        </small>
    </div>

    {{-- Status Produk --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">
            Status Produk <span class="text-danger">*</span>
        </label>

        <select name="status"
                class="form-select @error('status') is-invalid @enderror"
                required>

            <option value="1"
                {{ (string) old('status', isset($produk) ? (int) $produk->status : 1) === '1' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ (string) old('status', isset($produk) ? (int) $produk->status : 1) === '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="col-12 mb-3">
        <label class="form-label fw-semibold">
            Deskripsi
        </label>

        <textarea name="deskripsi"
                  rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Keterangan produk (opsional)">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>
