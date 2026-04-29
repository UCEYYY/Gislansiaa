@extends('layouts.app')
@section('title', 'Pengguna')
@section('icon', 'person-gear')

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

/* Nama user */
.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg,#198754,#0d6efd);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #fff;
    font-size: 13px;
    flex-shrink: 0;
}

.user-name {
    font-weight: 500;
    color: #fff;
}

/* EMAIL */
.text-muted {
    color: #8da5b8;
    font-size: 13px;
}

/* ROLE BADGE */
.role-badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 500;
}

.role-admin {
    background: rgba(25,135,84,.15);
    color: #4ade80;
}

.role-user {
    background: rgba(13,110,253,.15);
    color: #60a5fa;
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

/* EMPTY STATE */
.empty-state {
    padding: 40px 0;
    color: #4a6070;
}
</style>
@endpush

@section('content')
<div class="card">

    <div class="card-header">
        <span><i class="bi bi-person-gear me-2"></i>Daftar Pengguna</span>

        <a href="{{ route('users.create') }}" class="btn-add-box">
            <i class="bi bi-plus-circle"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $i }}</td>

                        {{-- NAMA --}}
                        <td style="text-align:left">
                            <div class="user-info">
                                <div class="avatar">
                                    {{ strtoupper(substr($user->name,0,1)) }}
                                </div>
                                <span class="user-name" style="color: #0f172a !important; font-weight: 700;">{{ $user->name }}</span>
                            </div>
                        </td>

                        {{-- EMAIL --}}
                        <td class="text-muted">{{ $user->email }}</td>

                        {{-- ROLE --}}
                        <td>
                            @foreach($user->roles as $role)
                                <span class="role-badge {{ $role->name == 'admin' ? 'role-admin' : 'role-user' }}">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </td>

                        {{-- TANGGAL --}}
                        <td class="text-muted">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="action-wrapper">

                                <a href="{{ route('users.edit', $user) }}"
                                   class="action-box action-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-box action-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center empty-state">
                            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                            Belum ada pengguna
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    @if($users->hasPages())
    <div class="card-body border-top" style="border-color:#2a3a50!important;">
        {{ $users->links() }}
    </div>
    @endif

</div>
@endsection