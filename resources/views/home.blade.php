@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection
@section('content')
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-border h-100">
                <div class="card-body">
                    <div class="p-4 rounded d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">Selamat Datang di</h3>
                            <h4 class="mb-0">APLIKASI DISTRIBUSI OBAT</h4>
                        </div>
                        <div class="text-end">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/img/dashboard.png') }}" alt="Logo" class="img-fluid" style="max-width: 120px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-sm-6 col-lg-6 mb-4">
            <div class="card card-border-shadow-primary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-dollar"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0">{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h4>
                    </div>
                    <p class="mb-1">Pendapatan Bulan Ini</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-6 mb-4">
            <div class="card card-border-shadow-info h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-group"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0">{{ $jumlahMember }}</h4>
                    </div>
                    <p class="mb-1">Jumlah Member</p>
                </div>
            </div>
        </div>
    </div>
    <!--/ Statistics Cards -->

    <!-- Chart Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Grafik Pembelian dan Penjualan</h5>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-warning me-2">Penjualan</span>
                        <span class="badge bg-primary">Pembelian</span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($bulan) !!},
                    datasets: [{
                        label: 'Penjualan',
                        data: {!! json_encode($dataPenjualan) !!},
                        type: 'line',
                        backgroundColor: 'transparent',
                        borderColor: '#ffc107',
                        borderWidth: 3,
                        pointBackgroundColor: '#ffc107',
                        pointBorderColor: '#ffc107',
                        pointRadius: 5,
                        fill: false,
                        order: 1
                    }, {
                        label: 'Pembelian',
                        data: {!! json_encode($dataPembelian) !!},
                        backgroundColor: '#007bff',
                        borderColor: '#007bff',
                        borderWidth: 1,
                        order: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: {{ $maxChart }},
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000000) {
                                        return (value / 1000000000).toFixed(1) + ' M';
                                    } else if (value >= 1000000) {
                                        return (value / 1000000).toFixed(0) + ' Jt';
                                    } else if (value >= 1000) {
                                        return (value / 1000).toFixed(0) + ' Rb';
                                    }
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
    </div>
@endsection
