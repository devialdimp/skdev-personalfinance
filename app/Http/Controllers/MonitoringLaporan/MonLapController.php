<?php

namespace App\Http\Controllers\MonitoringLaporan;

use App\Http\Controllers\Controller;
use App\Models\Peminjam;
use App\Models\Hutang;
use App\Models\Piutang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonLapController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $pemasukan = [
            'hari_ini'   => Transaksi::where('jenis_transaksi', 'Pemasukan')->whereDate('tanggal_transaksi', $today)->sum('nominal'),
            'minggu_ini' => Transaksi::where('jenis_transaksi', 'Pemasukan')->whereBetween('tanggal_transaksi', [$startOfWeek, $endOfWeek])->sum('nominal'),
            'bulan_ini'  => Transaksi::where('jenis_transaksi', 'Pemasukan')->whereMonth('tanggal_transaksi', $currentMonth)->whereYear('tanggal_transaksi', $currentYear)->sum('nominal'),
            'total'      => Transaksi::where('jenis_transaksi', 'Pemasukan')->sum('nominal'),
        ];

        $pengeluaran = [
            'hari_ini'   => Transaksi::where('jenis_transaksi', 'Pengeluaran')->whereDate('tanggal_transaksi', $today)->sum('nominal'),
            'minggu_ini' => Transaksi::where('jenis_transaksi', 'Pengeluaran')->whereBetween('tanggal_transaksi', [$startOfWeek, $endOfWeek])->sum('nominal'),
            'bulan_ini'  => Transaksi::where('jenis_transaksi', 'Pengeluaran')->whereMonth('tanggal_transaksi', $currentMonth)->whereYear('tanggal_transaksi', $currentYear)->sum('nominal'),
            'total'      => Transaksi::where('jenis_transaksi', 'Pengeluaran')->sum('nominal'),
        ];

        $saldoAkhir = $pemasukan['total'] - $pengeluaran['total'];

        // --- DATA HUTANG PIUTANG BARU ---
        $totalHutang = Hutang::where('status', 'Belum Lunas')->sum('sisa_hutang');
        $jumlahPinjamanHutang = Hutang::where('status', 'Belum Lunas')->count(); // Menghitung berapa banyak item hutang aktif

        $totalPiutang = Piutang::where('status', 'Belum Lunas')->sum('sisa_piutang');
        // Menghitung jumlah orang unik yang masih punya hutang ke kita (belum lunas)
        $jumlahOrangPeminjam = Piutang::where('status', 'Belum Lunas')->distinct('peminjam_id')->count('peminjam_id');

        $transaksiTerbaru = Transaksi::with(['hutang', 'piutang.peminjam'])->latest('tanggal_transaksi')->latest('id')->take(5)->get();

        return view('monlap.monlap', compact(
            'pemasukan',
            'pengeluaran',
            'saldoAkhir',
            'totalHutang',
            'jumlahPinjamanHutang', // Data baru dikirim ke view
            'totalPiutang',
            'jumlahOrangPeminjam',  // Data baru dikirim ke view
            'transaksiTerbaru'
        ));
    }

    public function cetak(Request $request)
    {
        $start = Carbon::now();
        $end = Carbon::now();

        // LOGIKA BARU: Cek apakah user mengisi input custom tanggal (tanggal_mulai & tanggal_selesai)
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $start = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $end = Carbon::parse($request->tanggal_selesai)->endOfDay();
        } else {
            // Jika input custom kosong, gunakan nilai dari opsi Dropdown
            $periode = $request->input('periode', 'bulan');

            if ($periode == 'hari') {
                $start = Carbon::now()->startOfDay();
                $end = Carbon::now()->endOfDay();
            } elseif ($periode == 'minggu') {
                $start = Carbon::now()->startOfWeek();
                $end = Carbon::now()->endOfWeek();
            } elseif ($periode == 'bulan') {
                $start = Carbon::now()->startOfMonth();
                $end = Carbon::now()->endOfMonth();
            }
        }

        $transaksis = Transaksi::with(['hutang', 'piutang.peminjam'])
            ->whereBetween('tanggal_transaksi', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->orderBy('tanggal_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $totalPemasukan = $transaksis->where('jenis_transaksi', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = $transaksis->where('jenis_transaksi', 'Pengeluaran')->sum('nominal');

        $tglMulai = $start->format('Y-m-d');
        $tglSelesai = $end->format('Y-m-d');

        return view('monlap.cetak', compact('transaksis', 'tglMulai', 'tglSelesai', 'totalPemasukan', 'totalPengeluaran'));
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
