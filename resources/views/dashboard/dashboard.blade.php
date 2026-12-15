@extends('layout.app')

@section('content')
    <style>
        /* Animasi Masuk & Hover yang lebih Halus */
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05) !important;
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
            transform: translateY(15px);
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom Scrollbar Super Tipis */
        .compact-list {
            max-height: 240px;
            /* Tinggi maksimal diperkecil */
            overflow-y: auto;
            padding-right: 4px;
        }

        .compact-list::-webkit-scrollbar {
            width: 4px;
        }

        .compact-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .compact-list::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        /* Dot Indicator */
        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Ukuran Icon Container Diperkecil */
        .icon-box {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
    </style>

    <section class="content">
        {{-- Padding atas-bawah diperkecil --}}
        <div class="container-fluid px-3 px-md-4 pt-3 pb-2">

            {{-- Header Section (Lebih Ringkas) --}}
            <div class="mb-3 fade-in-up d-flex justify-content-between align-items-center">
                <div>
                    <h4 class=" fw-bold text-dark mb-2">
                        <i class="bi bi-grid-1x2-fill me-2"></i>Dashboard SKDev.
                    </h4>
                </div>
                <div>
                    <span class="badge bg-white text-dark border border-secondary-subtle px-3 py-1 rounded-pill shadow-sm"
                        style="font-size: 0.75rem;">
                        <i class="far fa-calendar-alt text-primary me-1"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
                    </span>
                </div>
            </div>

            {{-- Baris 1: 4 Kartu Statistik (Padding dipotong dari p-4 ke p-3, Warna Solid Pastel) --}}
            <div class="row g-2 mb-3">

                {{-- Saldo Card --}}
                <div class="col-sm-6 col-xl-3 fade-in-up delay-1">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover" style="background-color: #eef2ff;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"
                                    style="color: #4338ca; font-size: 0.75rem; text-transform: uppercase;">Saldo
                                    Saya Saat Ini</span>
                                <div class="bg-white shadow-sm icon-box text-primary">
                                    <i class="fas fa-wallet" style="font-size: 0.8rem;"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold mb-0 mt-2" style="color: #3730a3;">Rp.
                                {{ number_format($saldoKas, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>

                {{-- Pemasukan Bulan Ini --}}
                <div class="col-sm-6 col-xl-3 fade-in-up delay-1">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover" style="background-color: #ecfdf5;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"
                                    style="color: #059669; font-size: 0.75rem; text-transform: uppercase;">Pemasukan (Bulan
                                    Ini)</span>
                                <div class="bg-white shadow-sm icon-box text-success">
                                    <i class="fas fa-arrow-down" style="font-size: 0.8rem;"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold mb-0 mt-2" style="color: #047857;">Rp.
                                {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>

                {{-- Pengeluaran Bulan Ini --}}
                <div class="col-sm-6 col-xl-3 fade-in-up delay-2">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover" style="background-color: #fef2f2;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"
                                    style="color: #dc2626; font-size: 0.75rem; text-transform: uppercase;">Pengeluaran
                                    (Bulan Ini)</span>
                                <div class="bg-white shadow-sm icon-box text-danger">
                                    <i class="fas fa-arrow-up" style="font-size: 0.8rem;"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold mb-0 mt-2" style="color: #b91c1c;">Rp.
                                {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>

                {{-- Total Piutang --}}
                <div class="col-sm-6 col-xl-3 fade-in-up delay-2">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover" style="background-color: #fffbeb;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"
                                    style="color: #d97706; font-size: 0.75rem; text-transform: uppercase;">Uang di Luar
                                    (Piutang)</span>
                                <div class="bg-white shadow-sm icon-box text-warning">
                                    <i class="fas fa-hand-holding-usd" style="font-size: 0.8rem;"></i>
                                </div>
                            </div>
                            <h4 class="fw-bold mb-0 mt-2" style="color: #b45309;">Rp.
                                {{ number_format($totalPiutang, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Baris 2: Grafik & Transaksi Terakhir --}}
            <div class="row g-2">

                {{-- Bagian Kiri: GRAFIK --}}
                <div class="col-lg-8 fade-in-up delay-3">
                    <div class="card bg-white shadow-sm rounded-4 h-100 card-hover border-0">
                        <div
                            class="card-header bg-white border-bottom-0 pt-3 pb-1 px-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i
                                    class="fas fa-chart-line me-2 text-primary opacity-75"></i>Arus Kas Tahunan</span>
                        </div>
                        <div class="card-body p-3 pt-0">
                            {{-- Tinggi Canvas dipotong drastis jadi 230px --}}
                            <div style="position: relative; height: 230px; width:100%">
                                <canvas id="arusKasChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bagian Kanan: Transaksi Terakhir --}}
                <div class="col-lg-4 fade-in-up delay-3">
                    <div class="card bg-white shadow-sm rounded-4 h-100 card-hover border-0">
                        <div
                            class="card-header bg-white border-bottom-0 pt-3 pb-1 px-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i
                                    class="fas fa-history me-2 text-primary opacity-75"></i>Aktivitas Terakhir</span>
                            <a href="{{ route('transaksi.index') }}" class="text-decoration-none fw-medium ms-auto"
                                style="font-size: 0.7rem;">Lihat Semua <i class="fas fa-chevron-right ms-1"></i></a>
                        </div>

                        <div class="card-body px-2 pb-2 pt-0">
                            <div class="compact-list mt-1">
                                @forelse($transaksiTerbaru as $tx)
                                    {{-- Item Transaksi Diperkecil Margin & Paddingnya --}}
                                    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="status-dot {{ $tx->jenis_transaksi == 'Pemasukan' ? 'bg-success' : 'bg-danger' }}"></span>
                                            <div>
                                                <span class="d-block fw-bold text-dark mb-0"
                                                    style="font-size: 0.75rem;">{{ $tx->kategori_transaksi }}</span>
                                                <span class="text-muted d-block" style="font-size: 0.65rem;">
                                                    {{ \Carbon\Carbon::parse($tx->tanggal_transaksi)->locale('id')->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span
                                                class="fw-bold {{ $tx->jenis_transaksi == 'Pemasukan' ? 'text-success' : 'text-danger' }}"
                                                style="font-size: 0.75rem;">
                                                {{ $tx->jenis_transaksi == 'Pemasukan' ? '+' : '-' }} Rp.
                                                {{ number_format($tx->nominal, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4 small">
                                        Belum ada transaksi tercatat.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const labelsBulan = @json($chartBulan);
            const dataPemasukan = @json($chartPemasukan);
            const dataPengeluaran = @json($chartPengeluaran);

            const ctx = document.getElementById('arusKasChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelsBulan,
                    datasets: [{
                            label: 'Pemasukan',
                            data: dataPemasukan,
                            backgroundColor: '#10b981', // Solid Green
                            borderRadius: 4,
                            barPercentage: 0.6
                        },
                        {
                            label: 'Pengeluaran',
                            data: dataPengeluaran,
                            backgroundColor: '#ef4444', // Solid Red
                            borderRadius: 4,
                            barPercentage: 0.6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        y: {
                            duration: 1000
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 6,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            titleFont: {
                                size: 11
                            },
                            bodyFont: {
                                size: 11
                            },
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) label += ': ';
                                    if (context.parsed.y !== null) {
                                        label += 'Rp. ' + new Intl.NumberFormat('id-ID').format(context
                                            .parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 10
                                }
                            }
                        },
                        y: {
                            border: {
                                display: false
                            },
                            grid: {
                                color: '#f1f5f9'
                            },
                            beginAtZero: true,
                            min: 500000,
                            max: 16000000,
                            ticks: {
                                font: {
                                    size: 10
                                },
                                callback: function(value) {
                                    if (value === 0) return '0';
                                    if (value >= 1000000) return (value / 1000000) + ' Jt';
                                    if (value >= 1000) return (value / 1000) + ' Rb';
                                    return value;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
