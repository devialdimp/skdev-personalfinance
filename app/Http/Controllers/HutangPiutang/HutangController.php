<?php

namespace App\Http\Controllers\HutangPiutang;

use App\Http\Controllers\Controller;
use App\Models\Hutang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class HutangController extends Controller
{
    public function index(Request $request)
    {
        $query = Hutang::query();

        // Fitur Pencarian berdasarkan nama pinjaman atau jenis
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_pinjaman', 'like', "%{$search}%")
                ->orWhere('jenis', 'like', "%{$search}%");
        }

        // Fitur Sorting
        if ($request->sort == 'terlama') {
            $query->oldest('tanggal_pinjam');
        } else {
            $query->latest('tanggal_pinjam');
        }

        // TAMBAHAN: Hitung total sisa hutang (dari query yang sudah difilter sebelum pagination)
        $totalSisaHutang = $query->sum('sisa_hutang');

        // Pagination
        $hutangs = $query->paginate(10)->withQueryString();

        // TAMBAHAN: Passing $totalSisaHutang ke view
        return view('HutangPiutang.hutang', compact('hutangs', 'totalSisaHutang'));
    }

    public function create()
    {
        // Tidak dipakai (menggunakan Modal)
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pinjaman'  => 'required|string|max:255',
            'jenis'          => 'required|string|max:100',
            'nominal_hutang' => 'required|numeric|min:0',
            'cicilan'        => 'required|numeric|min:0',
            'tanggal_pinjam' => 'required|date',
            'jatuh_tempo'    => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'         => 'required|in:Belum Lunas,Lunas'
            // sisa_hutang dihapus dari validasi karena otomatis
        ]);

        $data = $request->all();

        // OTOMATIS: Set sisa hutang sama dengan nominal awal hutang
        $data['sisa_hutang'] = $request->nominal_hutang;

        // Simpan data Hutang
        $hutang = Hutang::create($data);

        // OTOMATIS SIMPAN KE TABEL TRANSAKSI SEBAGAI PEMASUKAN (Optional, tapi sangat direkomendasikan agar balance dengan piutang)
        Transaksi::create([
            'jenis_transaksi'    => 'Pemasukan',
            'kategori_transaksi' => 'Menerima Pinjaman', // Pastikan kamu menambahkan kategori ini nanti di opsi dropdown JS jika ingin memunculkannya
            'hutang_id'          => $hutang->id,
            'nominal'            => $request->nominal_hutang,
            'tanggal_transaksi'  => $request->tanggal_pinjam,
            'keterangan'         => 'Menerima pinjaman dari ' . $request->nama_pinjaman,
        ]);

        return redirect()->route('hutang.index')->with('success', 'Data hutang berhasil ditambahkan dan otomatis tercatat sebagai Pemasukan!');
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
            'nama_pinjaman'  => 'required|string|max:255',
            'jenis'          => 'required|string|max:100',
            'nominal_hutang' => 'required|numeric|min:0',
            'cicilan'        => 'required|numeric|min:0',
            'tanggal_pinjam' => 'required|date',
            'jatuh_tempo'    => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'         => 'required|in:Belum Lunas,Lunas'
        ]);

        $hutang = Hutang::findOrFail($id);

        // Ambil nilai lama
        $nominalLama = $hutang->nominal_hutang;
        $sisaLama = $hutang->sisa_hutang;

        // Ambil nominal baru
        $nominalBaru = $request->nominal_hutang;

        // Hitung selisih
        $selisih = $nominalBaru - $nominalLama;

        // Update sisa hutang berdasarkan selisih
        $sisaBaru = $sisaLama + $selisih;

        // ❗ Pastikan tidak minus
        if ($sisaBaru < 0) {
            $sisaBaru = 0;
        }

        // Update data
        $hutang->update([
            'nama_pinjaman'  => $request->nama_pinjaman,
            'jenis'          => $request->jenis,
            'nominal_hutang' => $nominalBaru,
            'cicilan'        => $request->cicilan,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'jatuh_tempo'    => $request->jatuh_tempo,
            'status'         => $request->status,
            'sisa_hutang'    => $sisaBaru, // 🔥 penting
        ]);

        return redirect()->route('hutang.index')->with('success', 'Data hutang berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $hutang = Hutang::findOrFail($id);

        // Hapus juga transaksi yang terhubung dengan hutang ini agar saldo tidak kacau
        Transaksi::where('hutang_id', $hutang->id)->delete();

        $hutang->delete();

        return redirect()->route('hutang.index')->with('success', 'Data hutang (dan riwayat transaksinya) berhasil dihapus!');
    }
}
