@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('icon', 'person-plus')

@section('content')

{{-- Breadcrumb --}}
<nav style="font-size:13px;margin-bottom:20px">
    <a href="{{ route('users.index') }}" style="color:#6c8a9e;text-decoration:none">
        <i class="bi bi-person-gear me-1"></i>Pengguna
    </a>
    <span style="color:#4a6070;margin:0 8px">/</span>
    <span style="color:#cdd9e5">Tambah</span>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #6c8a9e; padding-bottom: 10px; border-bottom: 1px solid #2a3a50; margin-bottom: 18px;">
                    <i class="bi bi-person-plus me-2" style="color:#198754"></i>Form Tambah Pengguna
                </div>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span style="color:#f87171">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Nama lengkap user">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span style="color:#f87171">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="email@contoh.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <span style="color:#f87171">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password <span style="color:#f87171">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Peran <span style="color:#f87171">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="">-- Pilih Peran --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role')==$role->name ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pengguna
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection