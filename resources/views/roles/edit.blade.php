@extends('layouts.app')
@section('title', 'Edit Peran')
@section('icon', 'pencil-square')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-pencil me-2" style="color:#198754"></i>Edit Peran: {{ $role->name }}</div>
    <div class="card-body p-4">
        <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="form-label">Nama Peran</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $role->name) }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Izin</label>
            <div class="row g-2 mt-1">
                @foreach($permissions as $perm)
                <div class="col-md-6">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;
                                  padding:10px 14px;background:#162030;border:1px solid #2a3a50;
                                  border-radius:8px;font-size:13px;color:#cdd9e5">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                               style="accent-color:#198754;width:16px;height:16px"
                               {{ $role->permissions->contains('name', $perm->name) ? 'checked' : '' }}>
                        {{ $perm->name }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning" style="color:#000">
                <i class="bi bi-check-circle me-2"></i>Update Peran
            </button>
            <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection