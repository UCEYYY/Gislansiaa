@extends('layouts.app')
@section('title', 'Tambah Data Lansia')
@section('icon', 'person-plus')

@push('styles')
<style>
    .section-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6c8a9e;
        padding-bottom: 10px;
        border-bottom: 1px solid #2a3a50;
        margin-bottom: 18px;
    }
    .preview-foto {
        width: 100px; height: 100px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #2a3a50;
        display: none;
    }
    .geocode-note {
        background: linear-gradient(135deg, #10b98122, #05966922);
        border: 1px solid #10b98144;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<nav style="font-size:13px;margin-bottom:20px">
    <a href="{{ route('lansias.index') }}" style="color:#6c8a9e;text-decoration:none">
        <i class="bi bi-people me-1"></i>Lansia
    </a>
    <span style="color:#4a6070;margin:0 8px">/</span>
    <span style="color:#cdd9e5">Tambah Data</span>
</nav>

<form action="{{ route('lansias.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-4">

    {{-- Kolom Kiri --}}
    <div class="col-lg-8">

        {{-- Data Pribadi --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-person me-2" style="color:#198754"></i>Data Pribadi
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span style="color:#f87171">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="Masukkan nama lengkap">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK <span style="color:#f87171">*</span></label>
                        <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="16">
                        @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir <span style="color:#f87171">*</span></label>
                        <input type="date" name="tanggal_lahir"
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RT</label>
                        <input type="text" name="rt" class="form-control"
                               value="{{ old('rt') }}" placeholder="001">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RW</label>
                        <input type="text" name="rw" class="form-control"
                               value="{{ old('rw') }}" placeholder="002">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Lengkap <span style="color:#f87171">*</span></label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                  rows="2" placeholder="Jl. ...">{{ old('alamat') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Desa / Kelurahan</label>
                        <input type="text" name="desa" class="form-control"
                               value="{{ old('desa') }}" placeholder="Nama desa">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan <span style="color:#f87171">*</span></label>
                        <input type="text" name="kecamatan"
                               class="form-control @error('kecamatan') is-invalid @enderror"
                               value="{{ old('kecamatan') }}" placeholder="Nama kecamatan">
                        @error('kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten / Kota <span style="color:#f87171">*</span></label>
                        <input type="text" name="kabupaten"
                               class="form-control @error('kabupaten') is-invalid @enderror"
                               value="{{ old('kabupaten') }}" placeholder="Lombok Tengah">
                        @error('kabupaten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provinsi <span style="color:#f87171">*</span></label>
                        <input type="text" name="provinsi"
                               class="form-control @error('provinsi') is-invalid @enderror"
                               value="{{ old('provinsi') }}" placeholder="Nusa Tenggara Barat">
                        @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="note" class="form-control" rows="2"
                                  placeholder="Catatan tambahan...">{{ old('note') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pilih Koordinat --}}
        <div class="card">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-geo-alt me-2" style="color:#198754"></i>
                    Koordinat Lokasi (Auto)
                </div>
                <div class="geocode-note">
                    <i class="bi bi-lightning-charge-fill text-success me-2"></i>
                    <strong>Otomatis:</strong> Koordinat akan dihitung menggunakan geocoder dari alamat lengkap yang Anda masukkan.
                    Koordinat kosong = auto-generate.
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" id="latitude" class="form-control" readonly
                               value="{{ old('latitude') }}" placeholder="Auto dari alamat">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control" readonly
                               value="{{ old('longitude') }}" placeholder="Auto dari alamat">
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan --}}
    <div class="col-lg-4">

        {{-- Foto --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-image me-2" style="color:#198754"></i>Foto Lansia
                </div>
                <div class="text-center mb-3">
                    <img id="preview-foto" class="preview-foto mb-2" src="" alt="Preview">
                    <div id="foto-placeholder"
                         style="width:100px;height:100px;border-radius:10px;
                                background:#162030;border:2px dashed #2a3a50;
                                display:flex;align-items:center;justify-content:center;
                                margin:0 auto 12px;cursor:pointer;"
                         onclick="document.getElementById('foto').click()">
                        <div class="text-center">
                            <i class="bi bi-camera" style="font-size:24px;color:#4a6070"></i>
                            <div style="font-size:11px;color:#4a6070;margin-top:4px">Upload Foto</div>
                        </div>
                    </div>
                </div>
                <input type="file" name="foto" id="foto" accept="image/*"
                       class="form-control" onchange="previewFoto(this)">
                <div style="font-size:11px;color:#4a6070;margin-top:8px">
                    Format: JPG, JPEG, PNG. Maks 2MB.
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="card">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-send me-2" style="color:#198754"></i>Simpan Data
                </div>
                <p style="font-size:13px;color:#6c8a9e;margin-bottom:16px">
                    Data akan disimpan dengan status <strong style="color:#60a5fa">Menunggu</strong>
                    dan perlu diverifikasi oleh admin.
                </p>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Simpan Data
                    </button>
                    <a href="{{ route('lansias.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Batal
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</form>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-foto').src = e.target.result;
            document.getElementById('preview-foto').style.display = 'block';
            document.getElementById('foto-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
