@extends('layouts.app')
@section('title', 'Edit Data Lansia')
@section('icon', 'pencil-square')

@push('styles')
<style>
    .section-title {
        font-size: 12px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 1px; color: #6c8a9e;
        padding-bottom: 10px; border-bottom: 1px solid #2a3a50; margin-bottom: 18px;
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

<nav style="font-size:13px;margin-bottom:20px">
    <a href="{{ route('lansias.index') }}" style="color:#6c8a9e;text-decoration:none">
        <i class="bi bi-people me-1"></i>Lansia
    </a>
    <span style="color:#4a6070;margin:0 8px">/</span>
    <span style="color:#cdd9e5">Edit: {{ $lansia->nama }}</span>
</nav>

<form action="{{ route('lansias.update', $lansia->uuid) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row g-4">
    <div class="col-lg-8">

        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-person me-2" style="color:#198754"></i>Data Pribadi
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span style="color:#f87171">*</span></label>
                        <input type="text" name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $lansia->nama) }}">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK <span style="color:#f87171">*</span></label>
                        <input type="text" name="nik"
                               class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik', $lansia->nik) }}">
                        @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir <span style="color:#f87171">*</span></label>
                        <input type="date" name="tanggal_lahir"
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir', $lansia->tanggal_lahir) }}">
                        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RT</label>
                        <input type="text" name="rt" class="form-control"
                               value="{{ old('rt', $lansia->rt) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RW</label>
                        <input type="text" name="rw" class="form-control"
                               value="{{ old('rw', $lansia->rw) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Lengkap <span style="color:#f87171">*</span></label>
                        <textarea name="alamat"
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  rows="2">{{ old('alamat', $lansia->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Desa / Kelurahan</label>
                        <input type="text" name="desa" class="form-control"
                               value="{{ old('desa', $lansia->desa) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control"
                               value="{{ old('kecamatan', $lansia->kecamatan) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten / Kota</label>
                        <input type="text" name="kabupaten" class="form-control"
                               value="{{ old('kabupaten', $lansia->kabupaten) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="provinsi" class="form-control"
                               value="{{ old('provinsi', $lansia->provinsi) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="note" class="form-control"
                                  rows="2">{{ old('note', $lansia->note) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peta --}}
        <div class="card">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-geo-alt me-2" style="color:#198754"></i>
                    Koordinat Lokasi (Auto)
                </div>
                <div class="geocode-note">
                    <i class="bi bi-lightning-charge-fill text-success me-2"></i>
                    <strong>Otomatis:</strong> Koordinat akan dihitung otomatis dari alamat jika kosong.
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control" readonly
                               value="{{ old('latitude', $lansia->latitude) }}" placeholder="Auto dari alamat">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control" readonly
                               value="{{ old('longitude', $lansia->longitude) }}" placeholder="Auto dari alamat">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">

        {{-- Foto --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-image me-2" style="color:#198754"></i>Foto Lansia
                </div>
                <div class="text-center mb-3">
                    @if($lansia->foto)
                        <img src="{{ asset('storage/' . $lansia->foto) }}"
                             id="preview-foto"
                             style="width:100px;height:100px;border-radius:10px;
                                    object-fit:cover;border:2px solid #2a3a50">
                    @else
                        <div id="foto-placeholder"
                             style="width:100px;height:100px;border-radius:10px;
                                    background:#162030;border:2px dashed #2a3a50;
                                    display:flex;align-items:center;justify-content:center;
                                    margin:0 auto;cursor:pointer;"
                             onclick="document.getElementById('foto').click()">
                            <div class="text-center">
                                <i class="bi bi-camera" style="font-size:24px;color:#4a6070"></i>
                                <div style="font-size:11px;color:#4a6070;margin-top:4px">Upload Foto</div>
                            </div>
                        </div>
                    @endif
                </div>
                <input type="file" name="foto" id="foto" accept="image/*" class="form-control"
                       onchange="previewFoto(this)">
                <div style="font-size:11px;color:#4a6070;margin-top:8px">
                    Kosongkan jika tidak ingin mengubah foto.
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="card">
            <div class="card-body p-4">
                <div class="section-title">
                    <i class="bi bi-send me-2" style="color:#198754"></i>Simpan Perubahan
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning" style="color:#000">
                        <i class="bi bi-check-circle me-2"></i>Update Data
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
            let img = document.getElementById('preview-foto');
            if (!img) {
                img = document.createElement('img');
                img.id = 'preview-foto';
                img.style.cssText = 'width:100px;height:100px;border-radius:10px;object-fit:cover;border:2px solid #2a3a50';
                const ph = document.getElementById('foto-placeholder');
                if (ph) ph.replaceWith(img);
            }
            img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
