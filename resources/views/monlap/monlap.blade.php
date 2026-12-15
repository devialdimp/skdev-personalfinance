@extends('layout.app')

@section('content')
    {{-- Tambahan CSS untuk Efek Animasi & UI Modern --}}
    <style>
        /* Animasi Fade In Up */
        .animate-fade-up {
            opacity: 0;
            animation: fadeUp 0.6s ease-out forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Delay untuk efek bertahap */
        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        .delay-5 {
            animation-delay: 0.5s;
        }

        /* Efek Hover pada Card */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .1) !important;
        }

        /* Desain Tabel Kompak */
        .table-compact td,
        .table-compact th {
            padding: 0.6rem 0.75rem;
            vertical-align: middle;
        }

        .dotted-border {
            border-bottom: 1px dashed #dee2e6;
        }
    </style>

    <section class="content">
        <div class="container-fluid px-3 px-md-4 pb-5 mt-3">

            {{-- Header Section --}}
            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 animate-fade-up">
                <div>
                    <h2 class="h4 fw-bold text-dark mb-1">
                        <i class="fas fa-chart-pie me-2"></i>Monitoring & Laporan
                    </h2>
                    <p class="text-secondary small mb-0">Rangkuman statistik keuangan dan cetak laporan transaksi.</p>
                </div>
                <div class="bg-white border px-4 py-2 rounded-4 shadow-sm text-end hover-lift">
                    <span class="d-block small text-muted fw-medium mb-1">Saldo Saya Saat Ini</span>
                    <span class="fs-4 fw-bolder {{ $saldoAkhir < 0 ? 'text-danger' : 'text-success' }}">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- AREA STATISTIK CARD --}}
            <div class="row g-3 mb-4">

                {{-- Card 1: Hutang --}}
                <div class="col-sm-6 col-lg-3 animate-fade-up delay-1">
                    <div class="card border-0 bg-danger bg-opacity-10 shadow-sm rounded-4 h-100 hover-lift">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="text-danger fw-bold mb-1 small">Total Hutang</h6>
                                    <span
                                        class="badge bg-white text-danger border border-danger-subtle small shadow-sm rounded-pill">
                                        {{ $jumlahPinjamanHutang }} Pinjaman
                                    </span>
                                </div>
                                <div class="bg-white rounded-circle p-2 shadow-sm text-danger d-flex align-items-center justify-content-center"
                                    style="width: 38px; height: 38px;">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                            </div>
                            <div class="fw-bolder text-danger fs-5">
                                Rp. {{ number_format($totalHutang, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Piutang --}}
                <div class="col-sm-6 col-lg-3 animate-fade-up delay-2">
                    <div class="card border-0 bg-warning bg-opacity-10 shadow-sm rounded-4 h-100 hover-lift">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="text-warning fw-bold mb-1 small" style="color: #d39e00 !important;">Total
                                        Piutang</h6>
                                    <span
                                        class="badge bg-white text-warning border border-warning-subtle small shadow-sm rounded-pill"
                                        style="color: #d39e00 !important;">
                                        {{ $jumlahOrangPeminjam }} Peminjam
                                    </span>
                                </div>
                                <div class="bg-white rounded-circle p-2 shadow-sm text-warning d-flex align-items-center justify-content-center"
                                    style="width: 38px; height: 38px;">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                            </div>
                            <div class="fw-bolder text-warning fs-5" style="color: #d39e00 !important;">
                                Rp. {{ number_format($totalPiutang, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Pemasukan --}}
                <div class="col-sm-6 col-lg-3 animate-fade-up delay-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-success border-4 hover-lift">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-dark small mb-0">Pemasukan</h6>
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 text-success d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">
                                    <i class="fas fa-arrow-down small"></i>
                                </div>
                            </div>
                            <div class="small">
                                <div class="d-flex justify-content-between dotted-border pb-1 mb-2">
                                    <span class="text-muted">Hari Ini</span>
                                    <span class="fw-bold text-success">Rp.
                                        {{ number_format($pemasukan['hari_ini'], 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between dotted-border pb-1 mb-2">
                                    <span class="text-muted">Minggu Ini</span>
                                    <span class="fw-bold text-success">Rp.
                                        {{ number_format($pemasukan['minggu_ini'], 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-dark fw-semibold">Bulan Ini</span>
                                    <span class="fw-bolder text-success">Rp.
                                        {{ number_format($pemasukan['bulan_ini'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 4: Pengeluaran --}}
                <div class="col-sm-6 col-lg-3 animate-fade-up delay-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-danger border-4 hover-lift">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-dark small mb-0">Pengeluaran</h6>
                                <div class="bg-danger bg-opacity-10 rounded-circle p-2 text-danger d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">
                                    <i class="fas fa-arrow-up small"></i>
                                </div>
                            </div>
                            <div class="small">
                                <div class="d-flex justify-content-between dotted-border pb-1 mb-2">
                                    <span class="text-muted">Hari Ini</span>
                                    <span class="fw-bold text-danger">Rp.
                                        {{ number_format($pengeluaran['hari_ini'], 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between dotted-border pb-1 mb-2">
                                    <span class="text-muted">Minggu Ini</span>
                                    <span class="fw-bold text-danger">Rp.
                                        {{ number_format($pengeluaran['minggu_ini'], 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-dark fw-semibold">Bulan Ini</span>
                                    <span class="fw-bolder text-danger">Rp.
                                        {{ number_format($pengeluaran['bulan_ini'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Baris 3: Tabel Transaksi Terbaru dengan Fitur Cetak --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 animate-fade-up delay-5">
                <div
                    class="card-header bg-white border-bottom py-3 px-4 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <h6 class="fw-bold text-dark mb-0 text-nowrap">
                        <i class="fas fa-history text-secondary me-2"></i>Riwayat Transaksi Terbaru
                    </h6>

                    <div class="d-flex align-items-center flex-wrap gap-2 ms-xl-auto">
                        <form action="{{ route('monlap.cetak') }}" method="GET" target="_blank"
                            class="d-flex align-items-center flex-wrap gap-2 m-0">
                            {{-- Tanggal --}}
                            <div class="input-group input-group-sm shadow-sm" style="width: 240px;">
                                <input type="date" name="tanggal_mulai" class="form-control border-light-subtle"
                                    title="Dari Tanggal">
                                <span class="input-group-text bg-light border-light-subtle px-2 text-muted">-</span>
                                <input type="date" name="tanggal_selesai" class="form-control border-light-subtle"
                                    title="Sampai Tanggal">
                            </div>

                            <span class="small text-muted fw-semibold d-none d-sm-inline">/</span>

                            {{-- Periode --}}
                            <select name="periode"
                                class="form-select form-select-sm border-light-subtle fw-medium shadow-sm"
                                style="width: 120px;">
                                <option value="hari">Hari Ini</option>
                                <option value="minggu">Minggu Ini</option>
                                <option value="bulan" selected>Bulan Ini</option>
                            </select>

                            <button type="submit" class="btn btn-sm btn-primary shadow-sm px-3 text-nowrap rounded-3">
                                <i class="fas fa-print me-1"></i> Cetak
                            </button>
                        </form>

                        {{-- Tombol Lihat Semua --}}
                        <a href="{{ route('transaksi.index') }}"
                            class="btn btn-sm btn-light border shadow-sm px-3 text-nowrap rounded-3 text-dark fw-medium">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                {{-- Isi Tabel --}}
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-compact align-middle mb-0">
                            <thead class="bg-light small text-uppercase text-muted fw-semibold">
                                <tr class="text-center">
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 12%;">Tanggal</th>
                                    <th style="width: 13%;">Jenis</th>
                                    <th class="text-start" style="width: 25%;">Kategori Transaksi</th>
                                    <th class="text-start" style="width: 30%;">Keterangan</th>
                                    <th class="text-end pe-4" style="width: 15%;">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0 small">
                                @forelse($transaksiTerbaru as $index => $tx)
                                    <tr>
                                        <td class="text-center text-muted">{{ $index + 1 }}.</td>
                                        <td class="text-center fw-medium text-dark">
                                            {{ \Carbon\Carbon::parse($tx->tanggal_transaksi)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-center">
                                            @if ($tx->jenis_transaksi == 'Pemasukan')
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 rounded-pill w-100">Pemasukan</span>
                                            @else
                                                <span
                                                    class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1 rounded-pill w-100">Pengeluaran</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold d-block text-dark">{{ $tx->kategori_transaksi }}</span>
                                            @if ($tx->piutang)
                                                <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                    <i class="fas fa-user text-secondary me-1"></i>Peminjam:
                                                    {{ $tx->piutang->peminjam->nama_peminjam ?? '-' }}
                                                </span>
                                            @elseif($tx->hutang)
                                                <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                    <i class="fas fa-building text-secondary me-1"></i>Hutang:
                                                    {{ $tx->hutang->nama_pinjaman ?? '-' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-wrap text-secondary">
                                            {{ $tx->keterangan ?? '-' }}
                                        </td>
                                        <td
                                            class="text-end pe-4 fw-bolder {{ $tx->jenis_transaksi == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                            {{ $tx->jenis_transaksi == 'Pemasukan' ? '+' : '-' }} Rp.
                                            {{ number_format($tx->nominal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3"
                                                    style="width: 60px; height: 60px;">
                                                    <i class="fas fa-folder-open fs-4 text-secondary opacity-50"></i>
                                                </div>
                                                <span class="fw-medium">Belum ada transaksi yang tercatat.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
