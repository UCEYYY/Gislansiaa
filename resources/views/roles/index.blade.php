@extends('layouts.app')
@section('title', 'Peran & Izin')
@section('icon', 'shield-lock')

@push('styles')
<style>
.card {
    margin-bottom: 24px;
    border-radius: 14px;
    overflow: hidden;
}

.card-header {
    padding: 18px 22px;
    font-weight: 600;
    border-bottom: 1px solid #2a3a50;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* TABLE */
.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    font-size: 12px;
    letter-spacing: .5px;
    color: #94a3b8;
    padding: 14px;
    text-align: center;
}

.table tbody td {
    padding: 16px 14px;
    text-align: center;
    border-top: 1px solid #1f2a3a;
}

.table tbody tr:hover {
    background: rgba(255,255,255,0.02);
}

/* ROLE NAME */
.role-name {
    font-weight: 600;
    color: #fff;
    text-align: left;
}

/* BADGE JUMLAH */
.count-badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 11px;
    background: rgba(25,135,84,.15);
    color: #4ade80;
}

/* PERMISSION LIST */
.permission-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
}

.permission-badge {
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 11px;
    background: rgba(13,110,253,.15);
    color: #93c5fd;
    white-space: nowrap;
}

/* BUTTON TAMBAH */
.btn-add-box {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 12px;
    background: rgba(25,135,84,.15);
    color: #4ade80;
    font-weight: 500;
    text-decoration: none;
    transition: all .2s ease;
}

.btn-add-box:hover {
    background: rgba(25,135,84,.35);
    transform: translateY(-2px);
}

/* AKSI */
.action-wrapper {
    display: flex;
    justify-content: center;
    gap: 6px;
}

.action-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s ease;
    border: none;
    cursor: pointer;
}

/* WARNA */
.action-warning { background: rgba(255,193,7,.15); color:#fbbf24; }
.action-danger  { background: rgba(220,53,69,.15); color:#f87171; }

/* HOVER */
.action-box:hover {
    transform: scale(1.1);
    opacity: .9;
}

/* EMPTY */
.empty-state {
    padding: 40px 0;
    color: #4a6070;
}
</style>
@endpush

@section('content')
<div class="card">

    <div class="card-header">
        <span><i class="bi bi-shield-lock me-2"></i>Daftar Peran & Izin</span>

        <a href="{{ route('roles.create') }}" class="btn-add-box">
            <i class="bi bi-plus-circle"></i>
            <span>Tambah Peran</span>
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peran</th>
                        <th>Jumlah Izin</th>
                        <th>Izin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $i => $role)
                    <tr>
                        <td>{{ $roles->firstItem() + $i }}</td>

                        {{-- NAMA ROLE --}}
                        <td class="role-name">
                            {{ $role->name }}
                        </td>

                        {{-- JUMLAH IZIN --}}
                        <td>
                            <span class="count-badge">
                                {{ $role->permissions->count() }} izin
                            </span>
                        </td>

                        {{-- LIST IZIN --}}
                        <td>
                            <div class="permission-list">
                                @foreach($role->permissions as $perm)
                                <span class="permission-badge">
                                    {{ $perm->name }}
                                </span>
                                @endforeach
                            </div>
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="action-wrapper">

                                <a href="{{ route('roles.edit', $role) }}"
                                   class="action-box action-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('roles.destroy', $role) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus peran {{ $role->name }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-box action-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center empty-state">
                            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                            Belum ada peran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection