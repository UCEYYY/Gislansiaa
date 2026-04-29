@extends('layouts.app')
@section('title', 'Data Lansia')
@section('icon', 'people')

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

.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    font-size: 13px;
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

.table td:nth-child(2) {
    text-align: left;
    font-weight: 500;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.status-dikonfirmasi { background: rgba(25,135,84,.15); color: #4ade80; }
.status-ditolak { background: rgba(220,53,69,.15); color: #f87171; }
.status-meninggal { background: #f1f5f9; color: #64748b; }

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

.action-wrapper {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.action-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s ease;
    cursor: pointer;
    border: none;
}

.action-primary { background: rgba(13,110,253,.15); color:#60a5fa; }
.action-warning { background: rgba(255,193,7,.15); color:#fbbf24; }
.action-success { background: rgba(25,135,84,.15); color:#4ade80; }
.action-danger  { background: rgba(220,53,69,.15); color:#f87171; }

.action-box:hover {
    transform: scale(1.1);
    opacity: .9;
}
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <span>Daftar Lansia</span>
        <div class="d-flex gap-2">
@can('create lansia')
            <a href="{{ route('lansias.create') }}" class="btn-add-box">
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Lansia</span>
            </a>
@endcan
        </div>
    </div>

    {{-- Export/Import & Search --}}
    <div class="card-body border-bottom bg-light-subtle py-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <form method="GET" action="{{ route('lansias.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm w-75" 
                           value="{{ request('search') }}" placeholder="Cari Nama, NIK, alamat...">
                    <select name="status" class="form-select form-select-sm w-25">
                        <option value="">Semua</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikonfirmasi" {{ request('status') == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="meninggal" {{ request('status') == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search') || request('status'))
                    <a href="{{ route('lansias.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </form>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-flex justify-content-end gap-2">
                    <div class="dropdown">
                        <button class="btn btn-success btn-sm px-3" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-download me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('lansias.export') }}?{{ http_build_query(request()->query()) }}">
                                <i class="bi bi-filter me-2"></i>Export Filtered (CSV)
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('lansias.export') }}">
                                <i class="bi bi-list-ul me-2"></i>Export Semua (CSV)
                            </a></li>
                        </ul>
                    </div>
                    <form action="{{ route('lansias.import') }}" method="POST" enctype="multipart/form-data" class="d-inline" id="importForm">
                        @csrf
                        <input type="file" name="csv_file" accept=".csv" class="d-none" id="importCsv" onchange="document.getElementById('importForm').submit()">
                        <label for="importCsv" class="btn btn-warning btn-sm px-3 mb-0">
                            <i class="bi bi-upload me-1"></i>Import CSV
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
<tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Tanggal Pendataan</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lansias as $i => $l)
                    <tr>
                        <td>{{ $lansias->firstItem() + $i }}</td>
                        <td>{{ $l->nama }}</td>
                        <td>{{ $l->nik }}</td>
                        <td>{{ $l->created_at->format('d/m/Y') }}</td>
                        <td>{{ $l->user->name ?? '-' }}</td>
                        <td>
                            <span class="status-badge status-{{ $l->status }}">
                                @if($l->status === 'meninggal')
                                    <i class="bi bi-heartbreak me-1"></i>
                                @endif
                                {{ ucfirst($l->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-wrapper">
                                <a href="{{ route('lansias.show', $l->uuid) }}" class="action-box action-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
@can('edit lansia')
                                <a href="{{ route('lansias.edit', $l->uuid) }}" class="action-box action-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
@endcan
@can('verify lansia')
                                <button onclick="submitVerify('{{ $l->uuid }}','dikonfirmasi')" class="action-box action-success" title="Konfirmasi">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button onclick="submitVerify('{{ $l->uuid }}','ditolak')" class="action-box action-danger" title="Tolak">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                <button onclick="submitVerify('{{ $l->uuid }}','meninggal')" class="action-box" style="background: #f1f5f9; color: #64748b;" title="Tandai Meninggal">
                                    <i class="bi bi-heartbreak"></i>
                                </button>
@endcan
@can('delete lansia')
                                <button onclick="confirmDelete('{{ $l->uuid }}','{{ $l->nama }}')" class="action-box action-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
@endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            Tidak ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function submitVerify(uuid, status) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/lansias/${uuid}/verify`;
    form.innerHTML = `@csrf
        <input type="hidden" name="status" value="${status}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function confirmDelete(uuid, name) {
    if (confirm(`Hapus data ${name}?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/lansias/${uuid}`;
        form.innerHTML = `@csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
