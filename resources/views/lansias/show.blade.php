@extends('layouts.app')
@section('title', 'Detail Lansia')
@section('icon', 'person-badge')

@section('content')

<nav class="nav-breadcrumb">
    <a href="{{ route('lansias.index') }}">
        <i class="bi bi-people me-1"></i>Lansia
    </a>
    <span>/</span>
    <span>{{ $lansia->nama }}</span>
</nav>

<div class="row g-4">
    {{-- Info Utama --}}
    <div class="col-lg-4">
            <div class="card text-center p-4 mb-4">
            @if($lansia->foto)
                <img src="{{ asset('storage/' . $lansia->foto) }}"
                     style="width:120px;height:120px;border-radius:50%;object-fit:cover;
                            border:3px solid #198754;margin:0 auto 16px">
            @else
                <div style="width:120px;height:120px;border-radius:50%;
                            background:linear-gradient(135deg,#198754,#0d6efd);
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 16px;font-size:42px;font-weight:700;color:#fff">
                    {{ strtoupper(substr($lansia->nama, 0, 1)) }}
                </div>
            @endif
            <h5 class="text-title" style="margin-bottom:4px">{{ $lansia->nama }}</h5>
            <div class="text-muted-sm" style="margin-bottom:16px">{{ $lansia->nik }}</div>

            <span class="badge badge-{{ $lansia->status }}" style="font-size:13px;padding:6px 16px">
                {{ ucfirst(str_replace('_', ' ', $lansia->status)) }}
            </span>

            <hr style="border-color:#2a3a50;margin:20px 0">

            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted-sm">Umur</span>
                <span class="text-title">{{ $lansia->umur }} Tahun</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted-sm">Tgl Lahir</span>
                <span>{{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->format('d M Y') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted-sm">Petugas Pendata</span>
                <span class="text-title">{{ $lansia->user->name ?? '-' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted-sm">Tanggal Pendataan</span>
                <span>{{ $lansia->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="card p-3">
            <div class="d-grid gap-2">
@can('edit lansia')
                <a href="{{ route('lansias.edit', $lansia->uuid) }}" class="btn btn-warning btn-sm" style="color:#000">
                    <i class="bi bi-pencil me-2"></i>Edit Data
                </a>
                @endcan
                <a href="{{ route('lansias.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Detail & Peta --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-house me-2 card-header-icon"></i>Alamat</div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        ['label'=>'Alamat', 'value'=>$lansia->alamat],
                        ['label'=>'RT/RW', 'value'=>'RT '.$lansia->rt.' / RW '.$lansia->rw],
                        ['label'=>'Desa', 'value'=>$lansia->desa],
                        ['label'=>'Kecamatan', 'value'=>$lansia->kecamatan],
                        ['label'=>'Kabupaten', 'value'=>$lansia->kabupaten],
                        ['label'=>'Provinsi', 'value'=>$lansia->provinsi],
                    ] as $row)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#6c8a9e;text-transform:uppercase;
                                    letter-spacing:.8px;margin-bottom:4px">{{ $row['label'] }}</div>
                        <div style="color:#cdd9e5;font-size:14px">{{ $row['value'] ?? '-' }}</div>
                    </div>
                    @endforeach
                </div>
                @if($lansia->note)
                <hr style="border-color:#2a3a50;margin:16px 0">
                <div style="font-size:11px;color:#6c8a9e;text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px">Catatan</div>
                <div style="color:#cdd9e5;font-size:14px">{{ $lansia->note }}</div>
                @endif
            </div>
        </div>

        {{-- Mini Map --}}
        @if($lansia->latitude && $lansia->longitude)
        <div class="card">
            <div class="card-header"><i class="bi bi-geo-alt me-2 card-header-icon"></i>Lokasi di Peta</div>
            <div class="card-body p-3">
                <div id="map-show" class="map-container" style="height:280px;"></div>
                <div class="mt-2 text-muted-sm">
                    <i class="bi bi-pin-map me-1"></i>
                    {{ $lansia->latitude }}, {{ $lansia->longitude }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
@if($lansia->latitude && $lansia->longitude)
<script>
function initMap() {
    const pos = { lat: {{ $lansia->latitude }}, lng: {{ $lansia->longitude }} };
    const map = new google.maps.Map(document.getElementById("map-show"), {
        zoom: 15, center: pos,
        styles: [
            { elementType: "geometry", stylers: [{ color: "#1e2a3a" }] },
            { elementType: "labels.text.fill", stylers: [{ color: "#8da5b8" }] },
            { featureType: "road", elementType: "geometry", stylers: [{ color: "#2a3a50" }] },
            { featureType: "water", elementType: "geometry", stylers: [{ color: "#141b2d" }] },
        ]
    });
    new google.maps.Marker({ position: pos, map: map, title: "{{ $lansia->nama }}" });
}
window.initMap = initMap;
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
@endif
@endpush