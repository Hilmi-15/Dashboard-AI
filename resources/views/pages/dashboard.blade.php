@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="container-fluid animate__animated animate__fadeIn">
        @php
            $setting = \App\Models\Setting::first();
        @endphp
        <!-- Judul -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 fw-bold text-gray-800">
                Dashboard
            </h1>
            <p class="text-secondary">
                {{ \App\Models\Setting::first()->deskripsi_sistem ?? 'Monitoring Deteksi Wajah & Aktivitas Kamera' }}
            </p>
        </div>

        @if ($search)
            {{-- Hasil Pencarian --}}
            <div class="card shadow mb-4 mt-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        Hasil Pencarian untuk: "{{ $search }}"
                    </h6>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times"></i> Hapus
                    </a>
                </div>

                <div class="card-body">
                    @if ($hasilKamera->count() > 0)
                        <h6 class="fw-bold text-gray-700 mb-2">
                            <i class="fas fa-video text-primary"></i> Kamera Ditemukan
                        </h6>
                        <ul class="list-group mb-3">
                            @foreach ($hasilKamera as $kamera)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <strong>{{ $kamera->nama_kamera }}</strong><br>
                                        <small class="text-muted">Lokasi: {{ $kamera->lokasi }}</small>
                                    </span>
                                    <i class="fas fa-circle text-success"></i>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($hasilOrang->count() > 0)
                        <h6 class="fw-bold text-gray-700 mb-2">
                            <i class="fas fa-user text-success"></i> Orang Ditemukan
                        </h6>
                        <ul class="list-group">
                            @foreach ($hasilOrang as $orang)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <strong>{{ $orang->nama }}</strong><br>
                                        <small class="text-muted">
                                            Deteksi:
                                            {{ \Carbon\Carbon::parse($orang->waktu_terdeteksi)->format('d M Y H:i') }}
                                        </small>
                                    </span>
                                    <i class="fas fa-check-circle text-success"></i>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($hasilKamera->count() == 0 && $hasilOrang->count() == 0)
                        <p class="text-muted text-center mb-0">Tidak ada hasil yang cocok dengan pencarian.</p>
                    @endif
                </div>
            </div>
        @endif

        @if (!$search)
            <!-- Statistik -->
            <div class="row">

                <!-- Kamera Aktif -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                    Kamera Aktif
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">{{ $jumlahKamera }}</div>
                            </div>
                            <i class="fas fa-video fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>

                <!-- Jumlah Orang -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                    Total Orang
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">{{ $jumlahOrang }}</div>
                            </div>
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>

                <!-- Terdeteksi Hari Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                    Terdeteksi Hari Ini
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">{{ $terdeteksiHariIni }}</div>
                            </div>
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>

                <!-- Tidak Dikenali -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                    Tidak Dikenali
                                </div>
                                <div class="h5 mb-0 fw-bold text-gray-800">{{ $jumlahUnknown }}</div>
                            </div>
                            <i class="fas fa-user-slash fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">Grafik Deteksi Orang</h6>
                    <span class="text-xs text-muted">
                        <i class="fas fa-calendar text-primary"></i> {{ now()->format('d M Y') }}
                    </span>
                </div>
                <div class="card-body">
                    <canvas id="chartDeteksi"></canvas>
                </div>
            </div>

            <!-- Wajah Terakhir -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 fw-bold text-primary">
                    <i class="fas fa-user-circle"></i> Wajah Terakhir Dikenali
                </div>
                <div class="card-body text-center">
                    @if ($lastPerson)
                        <img src="{{ asset('storage/' . $lastPerson->foto) }}" width="120"
                            class="rounded-circle shadow mb-3">
                        <h5 class="fw-bold mb-0">{{ $lastPerson->nama }}</h5>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($lastPerson->waktu_terdeteksi)->diffForHumans() }}
                        </small>
                    @else
                        <p class="text-muted">Belum ada deteksi wajah terbaru.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartDeteksi');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Jumlah Deteksi',
                    data: {!! json_encode($values) !!},
                    borderWidth: 3,
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78,115,223,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
                    pointBackgroundColor: '#4e73df'
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
