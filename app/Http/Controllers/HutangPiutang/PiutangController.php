<?php

namespace App\Http\Controllers\HutangPiutang;

use App\Http\Controllers\Controller;
use App\Models\Piutang;
use App\Models\Peminjam;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    public function index(Request $request)
    {
        $query = Piutang::with('peminjam');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjam', function ($q) use ($search) {
                $q->where('nama_peminjam', 'like', "%{$search}%");
            })->orWhere('keterangan', 'like', "%{$search}%");
        }

        if ($request->sort == 'terlama') {
            $query->oldest('tanggal_meminjam');
        } else {
            $query->latest('tanggal_meminjam');
        }

        $piutangs = $query->paginate(10)->withQueryString();

        // 🔥 TOTAL
        $totalSisaPiutang = (clone $query)->sum('sisa_piutang');

        $listPeminjam = Peminjam::orderBy('nama_peminjam', 'asc')->get();

        return view('HutangPiutang.piutang', compact('piutangs', 'listPeminjam', 'totalSisaPiutang'));
    }

    public function create()
    {
        // Tidak dipakai (menggunakan Modal)
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id'      => 'required|exists:peminjams,id',
            'nominal_piutang'  => 'required|numeric|min:0',
            'tanggal_meminjam' => 'required|date',
            'jatuh_tempo'      => 'nullable|date|after_or_equal:tanggal_meminjam',
            'status'           => 'required|in:Belum Lunas,Lunas',
            'keterangan'       => 'nullable|string'
            // sisa_piutang dihapus dari validasi karena diisi otomatis
        ]);

        // Ambil semua data request
        $data = $request->all();

        // OTOMATIS: Set sisa piutang sama dengan nominal awal piutang
        $data['sisa_piutang'] = $request->nominal_piutang;

        // 1. Simpan data ke tabel Piutang dengan data yang sudah disesuaikan
        $piutang = Piutang::create($data);

        // 2. OTOMATIS SIMPAN KE TABEL TRANSAKSI SEBAGAI PENGELUARAN
        Transaksi::create([
            'jenis_transaksi'    => 'Pengeluaran',
            'kategori_transaksi' => 'Memberi Pinjaman',
            'piutang_id'         => $piutang->id,
            'nominal'            => $request->nominal_piutang,
            'tanggal_transaksi'  => $request->tanggal_meminjam,
            'keterangan'         => 'Memberi pinjaman',
        ]);

        return redirect()->route('piutang.index')->with('success', 'Data piutang berhasil ditambahkan dan otomatis tercatat sebagai Pengeluaran!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        // Tidak dipakai (menggunakan Modal)
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'peminjam_id'      => 'required|exists:peminjams,id',
            'nominal_piutang'  => 'required|numeric|min:0',
            'tanggal_meminjam' => 'required|date',
            'jatuh_tempo'      => 'nullable|date|after_or_equal:tanggal_meminjam',
            'status'           => 'required|in:Belum Lunas,Lunas',
            'keterangan'       => 'nullable|string'
        ]);

        $piutang = Piutang::findOrFail($id);

        // 1. Hitung selisih nominal baru dengan nominal lama
        $selisih_nominal = $request->nominal_piutang - $piutang->nominal_piutang;

        $dataUpdate = $request->all();

        $dataUpdate['sisa_piutang'] = $piutang->sisa_piutang + $selisih_nominal;

        if ($dataUpdate['sisa_piutang'] < 0) {
            return back()->with('error', 'Nominal piutang tidak valid! Sisa piutang tidak boleh kurang dari 0. Periksa kembali riwayat pembayaran.');
        }

        if ($dataUpdate['sisa_piutang'] == 0) {
            $dataUpdate['status'] = 'Lunas';
        }

        $piutang->update($dataUpdate);
        $transaksi = Transaksi::where('piutang_id', $piutang->id)
            ->where('jenis_transaksi', 'Pengeluaran')
            ->first();

        if ($transaksi) {
            $transaksi->update([
                'nominal'           => $request->nominal_piutang,
                'tanggal_transaksi' => $request->tanggal_meminjam,
            ]);
        }

        return redirect()->route('piutang.index')->with('success', 'Data piutang dan sisa tagihan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $piutang = Piutang::findOrFail($id);

        // Hapus juga transaksi yang terhubung dengan piutang ini (Opsional tapi disarankan agar data balance)
        Transaksi::where('piutang_id', $piutang->id)->delete();

        $piutang->delete();

        return redirect()->route('piutang.index')->with('success', 'Data piutang (dan riwayat transaksinya) berhasil dihapus!');
    }

    public function cetakPerjanjian(string $id)
    {
        $piutang = Piutang::with('peminjam')->findOrFail($id);

        // Memastikan data peminjam ada
        if (!$piutang->peminjam) {
            return back()->with('error', 'Data peminjam tidak ditemukan, tidak bisa mencetak surat.');
        }

        return view('HutangPiutang.cetak_perjanjian', compact('piutang'));
    }
}
