
@extends('layouts.kai')

@section('title', 'Data Produk')
@section('page_title', '')

@section('content')
<div class="product-page">

    <div class="product-heading">
        <div>
            <div class="breadcrumb-text">Master Data / Data Produk</div>
            <h3>Data Produk</h3>
            <p>Informasi produk yang dikelola dalam inventaris LPG.</p>
        </div>

        @if($produk)
            <span class="status-badge {{ $produk->status === 'aktif' ? 'active' : 'inactive' }}">
                {{ ucfirst($produk->status) }}
            </span>
        @endif
    </div>

    @if($produk)

    <div class="product-card">

        <div class="product-main">
            <div class="product-icon">
                <i class="fas fa-fire"></i>
            </div>

            <div>
                <span class="product-label">INFORMASI PRODUK</span>
                <h2>{{ $produk->nama_produk }}</h2>
                <p>{{ $produk->jenis_produk }}</p>
                <div class="product-description">
                    {{ $produk->deskripsi_produk ?: 'Belum ada deskripsi produk.' }}
                </div>
            </div>
        </div>

        <div class="section-divider"></div>

        <h5 class="section-title">Spesifikasi Produk</h5>

        <div class="spec-grid">
            <div class="spec-item">
                <span>Berat Bersih</span>
                <strong>{{ number_format((float)$produk->berat_bersih, 2, ',', '.') }} Kg</strong>
            </div>

            <div class="spec-item">
                <span>Jenis Produk</span>
                <strong>{{ $produk->jenis_produk }}</strong>
            </div>

            <div class="spec-item">
                <span>Kemasan</span>
                <strong>{{ $produk->kemasan }}</strong>
            </div>

            <div class="spec-item">
                <span>Satuan</span>
                <strong>{{ $produk->satuan }}</strong>
            </div>
        </div>

        <div class="section-divider"></div>

        <div class="price-heading">
            <div>
                <h5 class="section-title">Informasi Harga</h5>
                <p>Harga produk dapat disesuaikan dengan kebijakan perusahaan.</p>
            </div>
        </div>

        <div class="price-box">
            <div>
                <span>Harga Produk</span>

                <h3>
                    @if($produk->harga_produk !== null)
                        Rp {{ number_format($produk->harga_produk, 0, ',', '.') }}
                    @else
                        Belum ditentukan
                    @endif
                </h3>
            </div>

            <div class="price-type">
                <span>Jenis Harga</span>
                <strong>
                    {{ $produk->jenis_harga
                        ? ucfirst($produk->jenis_harga)
                        : 'Belum dipilih' }}
                </strong>
            </div>
        </div>

        <div class="product-footer">
            <div class="updated-info">
                <i class="far fa-clock"></i>
                Terakhir diperbarui:
                {{ $produk->updated_at?->format('d/m/Y H:i') ?? '-' }}
            </div>

            <button type="button"
                class="btn-edit"
                data-bs-toggle="modal"
                data-bs-target="#modalEditProduk">
                <i class="fas fa-edit"></i>
                Edit Informasi
            </button>
        </div>
    </div>

    <div class="information-note">
        <i class="fas fa-info-circle"></i>
        <div>
            <strong>Informasi Persediaan</strong>
            <p>
                Halaman ini hanya digunakan untuk mengelola informasi produk.
                Pengelolaan stok tetap dilakukan melalui menu Stok Pangkalan
                dan Stok Return.
            </p>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditProduk" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="{{ route('master-data.produk.update', $produk->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Informasi Produk</h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk"
                                class="form-control"
                                value="{{ old('nama_produk', $produk->nama_produk) }}"
                                required>
                            @error('nama_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Produk</label>
                            <textarea name="deskripsi_produk"
                                class="form-control" rows="3">{{ old('deskripsi_produk', $produk->deskripsi_produk) }}</textarea>
                            @error('deskripsi_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Berat Bersih (Kg)</label>
                                <input type="number" step="0.01"
                                    name="berat_bersih" class="form-control"
                                    value="{{ old('berat_bersih', $produk->berat_bersih) }}"
                                    required>
                                @error('berat_bersih')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Produk</label>
                                <input type="text" name="jenis_produk"
                                    class="form-control"
                                    value="{{ old('jenis_produk', $produk->jenis_produk) }}"
                                    required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kemasan</label>
                                <input type="text" name="kemasan"
                                    class="form-control"
                                    value="{{ old('kemasan', $produk->kemasan) }}"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan"
                                    class="form-control"
                                    value="{{ old('satuan', $produk->satuan) }}"
                                    required>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <h6 class="mb-3">Informasi Harga</h6>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" min="0" name="harga_produk"
                                class="form-control"
                                value="{{ old('harga_produk', $produk->harga_produk) }}"
                                placeholder="Masukkan nominal harga">
                            @error('harga_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Harga</label>
                            <select name="jenis_harga" class="form-select">
                                <option value="">Belum ditentukan</option>
                                <option value="beli"
                                    {{ old('jenis_harga', $produk->jenis_harga) === 'beli' ? 'selected' : '' }}>
                                    Harga Beli
                                </option>
                                <option value="jual"
                                    {{ old('jenis_harga', $produk->jenis_harga) === 'jual' ? 'selected' : '' }}>
                                    Harga Jual
                                </option>
                                <option value="acuan"
                                    {{ old('jenis_harga', $produk->jenis_harga) === 'acuan' ? 'selected' : '' }}>
                                    Harga Acuan
                                </option>
                            </select>
                            @error('jenis_harga')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Produk</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif"
                                    {{ old('status', $produk->status) === 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="nonaktif"
                                    {{ old('status', $produk->status) === 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @else
        <div class="product-card">
            <p>Data produk belum ditemukan. Periksa kembali tabel produks.</p>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
.product-page {
    padding-bottom: 30px;
}

.product-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    gap: 15px;
}

.breadcrumb-text {
    color: #8992a3;
    font-size: 13px;
    margin-bottom: 8px;
}

.product-heading h3 {
    font-size: 25px;
    font-weight: 700;
    color: #202938;
    margin-bottom: 5px;
}

.product-heading p {
    color: #8992a3;
    font-size: 14px;
    margin: 0;
}

.status-badge {
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-badge.active {
    background: #eaf8ef;
    color: #16834a;
}

.status-badge.inactive {
    background: #f1f2f4;
    color: #697386;
}

.product-card {
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 15px;
    padding: 27px;
    box-shadow: 0 4px 18px rgba(30,41,59,.04);
}

.product-main {
    display: flex;
    align-items: center;
    gap: 22px;
}

.product-icon {
    width: 85px;
    height: 85px;
    min-width: 85px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf4ff;
    color: #2563eb;
    font-size: 34px;
}

.product-label {
    color: #8992a3;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .8px;
}

.product-main h2 {
    font-size: 26px;
    font-weight: 700;
    color: #202938;
    margin: 5px 0;
}

.product-main p {
    color: #2563eb;
    font-size: 13px;
    margin-bottom: 7px;
}

.product-description {
    color: #778196;
    font-size: 14px;
    line-height: 1.6;
}

.section-divider {
    height: 1px;
    background: #edf0f4;
    margin: 25px 0;
}

.section-title {
    font-size: 15px;
    font-weight: 700;
    color: #344054;
    margin-bottom: 18px;
}

.spec-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}

.spec-item {
    background: #f8f9fc;
    border-radius: 10px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.spec-item span,
.price-box span {
    color: #8992a3;
    font-size: 12px;
}

.spec-item strong {
    color: #344054;
    font-size: 14px;
}

.price-heading p {
    color: #8992a3;
    font-size: 13px;
}

.price-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8faff;
    border: 1px solid #e8eefb;
    border-radius: 12px;
    padding: 20px;
    gap: 20px;
}

.price-box h3 {
    color: #16834a;
    font-size: 25px;
    font-weight: 700;
    margin: 7px 0 0;
}

.price-type {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.price-type strong {
    color: #344054;
    font-size: 14px;
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 25px;
    gap: 15px;
}

.updated-info {
    color: #8992a3;
    font-size: 12px;
}

.btn-edit {
    background: #2563eb;
    border: 0;
    border-radius: 8px;
    color: #fff;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
}

.btn-edit:hover {
    background: #1d4ed8;
}

.information-note {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    background: #f5f8ff;
    border: 1px solid #e4ebfa;
    border-radius: 12px;
    padding: 17px;
    margin-top: 20px;
    color: #3478dc;
}

.information-note p {
    color: #778196;
    font-size: 13px;
    line-height: 1.6;
    margin: 5px 0 0;
}

.information-note strong {
    color: #344054;
    font-size: 13px;
}

@media(max-width: 768px) {
    .spec-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .product-main {
        align-items: flex-start;
    }

    .product-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .price-box {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
@endpush
