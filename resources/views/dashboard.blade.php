@extends('layouts.dashboard')

@section('content')

{{-- HEADER --}}
<div class="alert alert-primary shadow-sm d-flex align-items-center">
    <i class="bi bi-info-circle-fill fs-4 me-2"></i>
    <strong>Sistem Informasi Jalan Rusak (SIJARU)</strong> — Monitoring & Informasi Wilayah Terdampak
</div>

{{-- STATISTIK --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-geo-alt-fill text-primary fs-2"></i>
                <h6 class="mt-2">Total Jalan</h6>
                <h3 class="fw-bold">{{ $totalJalan ?? 15 }} Jalan</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-people-fill text-success fs-2"></i>
                <h6 class="mt-2">Kerusakan Ringan</h6>
                <h3 class="fw-bold">{{ $ringan ?? 5 }} Laporan</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-2"></i>
                <h6 class="mt-2">Kerusakan Berat</h6>
                <h3 class="fw-bold">{{ $berat ?? 3 }} Laporan</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-x-octagon-fill text-danger fs-2"></i>
                <h6 class="mt-2">Selesai Diperbaiki</h6>
                <h3 class="fw-bold">{{ $selesai ?? 8 }} Jalan</h3>
            </div>
        </div>
    </div>
</div>

<div class="position-relative">
    <img src="{{ asset('images/peta-indonesia.png') }}"
         class="img-fluid rounded shadow">

    <div class="position-absolute top-0 start-0 m-3 bg-white p-3 rounded shadow">
        <h6 class="fw-bold mb-1">Status Kota Medan</h6>
        <small>⚠️ Beberapa jalan memerlukan perbaikan segera</small>
    </div>
</div>


{{-- PETA --}}



{{-- INFORMASI KEJADIAN --}}
<div class="row">
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📢 Informasi Terbaru</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🚧 Jl. Gatot Subroto mengalami kerusakan parah</li>
                    <li class="mb-2">🛠️ Perbaikan Jl. Sisingamangaraja sedang berlangsung</li>
                    <li class="mb-2">⚠️ Jl. Iskandar Muda perlu penanganan segera</li>
                    <li class="mb-2">✅ Jl. SM Raja telah selesai diperbaiki</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">📅 Timeline Perbaikan</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🕘 <strong>08.00</strong> – Survey lokasi kerusakan jalan</li>
                    <li class="mb-2">🕛 <strong>10.30</strong> – Tim perbaikan tiba di lokasi</li>
                    <li class="mb-2">🕒 <strong>13.00</strong> – Proses penambalan lubang dimulai</li>
                    <li class="mb-2">🕕 <strong>16.45</strong> – Pekerjaan selesai dan jalan dibuka</li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="text-center mt-4 text-muted">
    <small>© 2026 Sistem Informasi Jalan Rusak (SIJARU) | Dashboard Monitoring Kota Medan</small>
</div>

@endsection

{{-- PETA DUMMY --}}
@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-0.7893, 113.9213], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Marker Dummy untuk Jalan Rusak di Medan
    L.marker([3.5952, 98.6722]).addTo(map).bindPopup("Jl. Gatot Subroto - Lubang Berat");
    L.marker([3.5833, 98.6667]).addTo(map).bindPopup("Jl. Sisingamangaraja - Retak Sedang");
    L.marker([3.5878, 98.6745]).addTo(map).bindPopup("Jl. Iskandar Muda - Bergelombang Ringan");
</script>
@endpush
