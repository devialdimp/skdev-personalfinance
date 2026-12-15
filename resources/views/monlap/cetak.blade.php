<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan SKDev</title>
    <link rel="icon" type="image/png" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">
    <link rel="shortcut icon" href="{{ asset('adminlte/dist/assets/img/DEVMPLOGOCIRCLE.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .table th {
            background-color: #f8f9fa !important;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body class="bg-white p-4">

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h3 class="fw-bold mb-0">LAPORAN KEUANGAN PRIBADI</h3>
            <p class="mb-0 text-muted">Sistem Keuangan DevMp (SKDev)</p>
        </div>
        <div class="text-end">
            <p class="mb-0"><strong>Periode:</strong>
                {{ \Carbon\Carbon::parse($tglMulai)->translatedFormat('d M Y') }} -
                {{ \Carbon\Carbon::parse($tglSelesai)->translatedFormat('d M Y') }}</p>
            <p class="mb-0 small text-muted">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d M Y, H:i') }}
            </p>
        </div>
    </div>

    <div class="row mb-4 text-center">
        <div class="col-4">
            <div class="border rounded p-2 bg-light">
                <span class="d-block mb-1">Total Pemasukan</span>
                <strong class="text-success fs-6">Rp. {{ number_format($totalPemasukan, 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded p-2 bg-light">
                <span class="d-block mb-1">Total Pengeluaran</span>
                <strong class="text-danger fs-6">Rp. {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded p-2 bg-light">
                <span class="d-block mb-1">Saldo Saya Saat Ini (Net)</span>
                <strong class="{{ $totalPemasukan - $totalPengeluaran >= 0 ? 'text-primary' : 'text-danger' }} fs-6">
                    Rp. {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead>
            <tr class="text-center">
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 25%;">Kategori / Relasi</th>
                <th style="width: 25%;">Keterangan</th>
                <th style="width: 15%;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $tx)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($tx->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ $tx->jenis_transaksi }}
                    </td>
                    <td>
                        <span class="fw-bold">{{ $tx->kategori_transaksi }}</span>
                        @if ($tx->piutang)
                            <br><small class="text-muted">Peminjam:
                                {{ $tx->piutang->peminjam->nama_peminjam ?? '-' }}</small>
                        @elseif($tx->hutang)
                            <br><small class="text-muted">Hutang: {{ $tx->hutang->nama_pinjaman ?? '-' }}</small>
                        @endif
                    </td>
                    <td>{{ $tx->keterangan ?? '-' }}</td>
                    <td
                        class="text-end fw-semibold {{ $tx->jenis_transaksi == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                        {{ $tx->jenis_transaksi == 'Pemasukan' ? '+' : '-' }} Rp.
                        {{ number_format($tx->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-3 text-muted">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-end mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary px-4 shadow-sm"><i class="fas fa-print me-2"></i> Cetak
            Halaman</button>
        <button onclick="window.close()" class="btn btn-secondary px-4 shadow-sm ms-2">Tutup</button>
    </div>

    {{-- Script auto-print saat halaman terbuka --}}
    <script>
        window.onload = function() {
            // Uncomment baris di bawah jika ingin otomatis print saat diklik dari dashboard
            // window.print();
        }
    </script>
</body>

</html>
