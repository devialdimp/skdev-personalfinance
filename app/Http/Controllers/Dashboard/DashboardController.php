<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Hutang;
use App\Models\Piutang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // 1. STATISTIK KARTU (Ringkasan Cepat)
        $totalPemasukanAll = Transaksi::where('jenis_transaksi', 'Pemasukan')->sum('nominal');
        $totalPengeluaranAll = Transaksi::where('jenis_transaksi', 'Pengeluaran')->sum('nominal');
        $saldoKas = $totalPemasukanAll - $totalPengeluaranAll;

        $pemasukanBulanIni = Transaksi::where('jenis_transaksi', 'Pemasukan')
            ->whereMonth('tanggal_transaksi', $currentMonth)
            ->whereYear('tanggal_transaksi', $currentYear)
            ->sum('nominal');

        $pengeluaranBulanIni = Transaksi::where('jenis_transaksi', 'Pengeluaran')
            ->whereMonth('tanggal_transaksi', $currentMonth)
            ->whereYear('tanggal_transaksi', $currentYear)
            ->sum('nominal');

        $totalPiutang = Piutang::where('status', 'Belum Lunas')->sum('sisa_piutang');

        // 2. DATA UNTUK GRAFIK (Chart.js) - Periode Tahun Berjalan
        // Mengambil total per bulan menggunakan selectRaw
        $pemasukanPerBulan = Transaksi::where('jenis_transaksi', 'Pemasukan')
            ->whereYear('tanggal_transaksi', $currentYear)
            ->selectRaw('MONTH(tanggal_transaksi) as bulan, SUM(nominal) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')->toArray();

        $pengeluaranPerBulan = Transaksi::where('jenis_transaksi', 'Pengeluaran')
            ->whereYear('tanggal_transaksi', $currentYear)
            ->selectRaw('MONTH(tanggal_transaksi) as bulan, SUM(nominal) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')->toArray();

        // Siapkan array kosong untuk 12 bulan
        $chartBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        // Isi array sesuai urutan bulan (1-12)
        for ($i = 1; $i <= 12; $i++) {
            $chartPemasukan[] = $pemasukanPerBulan[$i] ?? 0;
            $chartPengeluaran[] = $pengeluaranPerBulan[$i] ?? 0;
        }

        // 3. TRANSAKSI TERBARU UNTUK TABEL BAWAH
        $transaksiTerbaru = Transaksi::latest('tanggal_transaksi')->latest('id')->take(5)->get();

        return view('dashboard.dashboard', compact(
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'totalPiutang',
            'chartBulan',
            'chartPemasukan',
            'chartPengeluaran',
            'currentYear',
            'transaksiTerbaru'
        ));
    }
}
