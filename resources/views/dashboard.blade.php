@extends('layouts.app')
@section('title', 'Dashboard')
@section('icon', 'speedometer2')

@push('styles')
<style>
    /* ===== MAP ===== */
    #map {
        height: 420px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: var(--card-bg);
        box-shadow: var(--shadow);
    }

    /* ===== RECENT ITEMS ===== */
    .recent-item {
        padding: 16px 0;
        border-bottom: 1px solid var(--border-light);
        transition: background 0.2s ease;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .recent-item:hover {
        background: var(--sidebar-hover);
        border-radius: 8px;
        padding-left: 8px;
        padding-right: 8px;
        margin: 0 -8px;
    }

    .recent-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9375rem;
    }

    .recent-nik {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-family: monospace;
    }

    .recent-meta {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    /* ===== STAT CARD GRID ===== */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card-vertical {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 12px;
        text-align: center;
        transition: all 0.2s ease;
        height: 100%;
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: var(--shadow);
    }

    .stat-card-vertical:hover {
        border-color: var(--primary-border);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .stat-card-vertical .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        margin: 0 auto 8px;
    }

    .stat-card-vertical .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2px;
        line-height: 1.2;
    }

    .stat-card-vertical .stat-label {
        font-size: 0.6875rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    /* ===== STAT CARD COLOR VARIANTS ===== */
    .stat-icon.total {
        background: var(--sidebar-bg);
        color: var(--text-secondary);
    }

    .stat-icon.confirmed {
        background: var(--success-bg);
        color: var(--success-text);
    }

    .stat-icon.pending {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .stat-icon.rejected {
        background: var(--danger-bg);
        color: var(--danger-text);
    }

    .stat-icon.deceased {
        background: #f1f5f9;
        color: var(--text-muted);
    }

    .stat-value.confirmed { color: var(--success-text); }
    .stat-value.pending { color: #1d4ed8; }
    .stat-value.rejected { color: var(--danger-text); }
    .stat-value.deceased { color: var(--text-muted); }

    /* ===== BADGE STATUS ===== */
    .badge-status {
        font-size: 0.6875rem;
        font-weight: 600;
        padding: 0.25rem 0.625rem;
        border-radius: 6px;
        text-transform: lowercase;
    }

    .badge-status.menunggu {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #93c5fd;
    }

    .badge-status.dikonfirmasi {
        background: var(--success-bg);
        color: var(--success-text);
        border: 1px solid var(--success-border);
    }

    .badge-status.ditolak,
    .badge-status.rejected {
        background: var(--danger-bg);
        color: var(--danger-text);
        border: 1px solid var(--danger-border);
    }

    .badge-status.meninggal {
        background: #f1f5f9;
        color: var(--text-muted);
        border: 1px solid var(--border);
    }

    /* ===== CARD OVERRIDES ===== */
    .card {
        margin-bottom: 24px;
    }

    .card-header {
        padding: 1rem 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        border-bottom: 1px solid var(--border);
        background: var(--card-bg);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-header i {
        color: var(--primary);
        font-size: 1.125rem;
    }

    .card-body {
        padding: 1.25rem;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        color: var(--text-muted);
        padding: 2rem 1rem;
    }

    .empty-state i {
        font-size: 2rem;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        opacity: 0.6;
    }

    .empty-state div {
        font-size: 0.875rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        #map { height: 300px; }
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-card-vertical { min-height: 85px; padding: 12px 8px; }
        .stat-card-vertical .stat-value { font-size: 1.25rem; }
        .stat-card-vertical .stat-label { font-size: 0.625rem; }
    }

    @media (max-width: 480px) {
        .stat-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- STAT CARDS --}}
<div class="stat-grid">
    <div class="stat-card-vertical">
        <div class="stat-icon total">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['total']) }}</div>
        <div class="stat-label">Total Lansia</div>
    </div>

    <div class="stat-card-vertical">
        <div class="stat-icon confirmed">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="stat-value confirmed">{{ number_format($stats['confirmed']) }}</div>
        <div class="stat-label">Dikonfirmasi</div>
    </div>

    <div class="stat-card-vertical">
        <div class="stat-icon pending">
            <i class="bi bi-clock-history"></i>
        </div>
        <div class="stat-value pending">{{ number_format($stats['pending']) }}</div>
        <div class="stat-label">Menunggu</div>
    </div>

    <div class="stat-card-vertical">
        <div class="stat-icon rejected">
            <i class="bi bi-x-circle-fill"></i>
        </div>
        <div class="stat-value rejected">{{ number_format($stats['rejected']) }}</div>
        <div class="stat-label">Ditolak</div>
    </div>

    <div class="stat-card-vertical">
        <div class="stat-icon deceased">
            <i class="bi bi-heartbreak"></i>
        </div>
        <div class="stat-value deceased">{{ number_format($stats['deceased']) }}</div>
        <div class="stat-label">Meninggal</div>
    </div>
</div>

{{-- DATA TERBARU --}}
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-clock-history"></i>
            Data Terbaru
        </div>
        <div class="card-body p-0">
            @forelse($recentLansias as $lansia)
            <div class="recent-item px-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="recent-name">{{ $lansia->nama }}</div>
                        <div class="recent-nik">NIK: {{ $lansia->nik }}</div>
                    </div>
                    <span class="badge-status {{ $lansia->status }}">
                        {{ $lansia->status }}
                    </span>
                </div>
                <div class="recent-meta">
                    <i class="bi bi-person"></i>
                    <span>{{ $lansia->user->name ?? '-' }}</span>
                    @if($lansia->created_at)
                    <span>•</span>
                    <span>{{ $lansia->created_at->diffForHumans() }}</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <div>Belum ada data lansia</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- MAP --}}
<div class="card">
    <div class="card-header">
        <i class="bi bi-geo-alt-fill"></i>
        Peta Sebaran Koordinat Lansia
    </div>
    <div class="card-body">
        <div id="map"></div>
        <small class="text-muted d-block mt-2">
            <i class="bi bi-info-circle me-1"></i>
            Klik marker untuk melihat detail (fitur coming soon)
        </small>
    </div>
</div>

@endsection

@push('scripts')
<script>
const lansias = @json($lansias);

// Color mapping for markers (light mode optimized)
const markerColors = {
    'diketahui': '#059669',      // green-600
    'menunggu': '#2563eb',        // blue-600
    'ditolak': '#dc2626',         // red-600
    'meninggal': '#64748b',       // slate-500
    'default': '#64748b'
};

function initMap() {
    // Center: Lombok Tengah
    const center = { lat: -8.6529, lng: 116.2754 };

    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 10,
        center: center,
        // Light mode map styling
        styles: [
            { featureType: "all", elementType: "geometry", stylers: [{ color: "#f8fafc" }] },
            { featureType: "water", elementType: "geometry", stylers: [{ color: "#dbeafe" }] },
            { featureType: "road", elementType: "geometry", stylers: [{ color: "#ffffff" }] },
            { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] }
        ]
    });

    // Add markers
    lansias.forEach(l => {
        if (!l.latitude || !l.longitude) return;

        const color = markerColors[l.status] || markerColors['default'];
        
        const marker = new google.maps.Marker({
            position: { 
                lat: parseFloat(l.latitude), 
                lng: parseFloat(l.longitude) 
            },
            map: map,
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 9,
                fillColor: color,
                fillOpacity: 1,
                strokeColor: "#ffffff",
                strokeWeight: 2
            },
            title: l.nama
        });

        // Optional: Info window on click
        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="font-family:Inter,sans-serif; padding:8px 12px; min-width:180px;">
                    <strong style="color:#0f172a; font-size:14px;">${l.nama}</strong><br>
                    <span style="color:#64748b; font-size:12px;">NIK: ${l.nik}</span><br>
                    <span style="display:inline-block; margin-top:6px; padding:2px 8px; border-radius:4px; 
                           background:${color}20; color:${color}; font-size:11px; font-weight:500;">
                        ${l.status}
                    </span>
                </div>
            `
        });

        marker.addListener("click", () => {
            infoWindow.open(map, marker);
        });
    });

    // Optional: Add a marker for center location
    new google.maps.Marker({
        position: center,
        map: map,
        icon: {
            path: google.maps.SymbolPath.BACKWARD_CLOSED_ARROW,
            scale: 10,
            fillColor: "#198754",
            fillOpacity: 1,
            strokeColor: "#ffffff",
            strokeWeight: 2
        },
        title: "Pusat Lombok Tengah"
    });
}

// Initialize map when script loads
window.initMap = initMap;
</script>

{{-- Ganti YOUR_API_KEY dengan API Key Google Maps Anda --}}
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
@endpush