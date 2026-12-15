<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Hutang;
use App\Models\Piutang;
use Illuminate\Http\Request;
use App\Jobs\SendTransaksiNotificationJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['hutang', 'piutang.peminjam']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('kategori_transaksi', 'like', "%{$search}%")
                ->orWhere('keterangan', 'like', "%{$search}%");
        }

        // --- PERBAIKAN LOGIKA SORTING ---
        // Jika user sengaja memilih 'terlama'
        if ($request->sort == 'terlama') {
            $query->orderBy('tanggal_transaksi', 'asc')
                ->orderBy('id', 'asc');
        }
        // Jika tidak memilih apa-apa atau memilih 'terbaru' (DEFAULT)
        else {
            $query->orderBy('tanggal_transaksi', 'desc')
                ->orderBy('id', 'desc');
        }

        $transaksis = $query->paginate(10)->withQueryString();

        $listHutang = Hutang::where('status', 'Belum Lunas')->get();
        // Tampilkan semua piutang (termasuk yang lunas, siapa tahu mau ditambah pinjaman lagi)
        $listPiutang = Piutang::with('peminjam')->get();

        $totalPemasukan = Transaksi::where('jenis_transaksi', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = Transaksi::where('jenis_transaksi', 'Pengeluaran')->sum('nominal');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        return view('transaksi.transaksi', compact('transaksis', 'listHutang', 'listPiutang', 'saldoAkhir'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_transaksi'    => 'required|in:Pemasukan,Pengeluaran',
            'kategori_transaksi' => 'required|string|max:100',
            'nominal'            => 'required|numeric|min:0',
            'tanggal_transaksi'  => 'required|date',
            'keterangan'         => 'nullable|string',
            'piutang_id'         => 'nullable|exists:piutangs,id',
            'hutang_id'          => 'nullable|exists:hutangs,id',
        ]);

        $data = $request->all();

        // Validasi pembersihan ID berdasarkan Kategori
        if (!in_array($data['kategori_transaksi'], ['Orang Membayar Hutang', 'Memberi Pinjaman'])) {
            $data['piutang_id'] = null;
        }
        if (!in_array($data['kategori_transaksi'], ['Membayar Hutang', 'Menerima Pinjaman'])) {
            $data['hutang_id'] = null;
        }

        DB::transaction(function () use ($data, $request) {
            // 1. Buat Transaksi
            $transaksi = Transaksi::create($data);

            // 2. LOGIKA OTOMATISASI KE TABEL PIUTANG (Tetap dipertahankan)
            if ($transaksi->piutang_id) {
                $piutang = Piutang::find($transaksi->piutang_id);
                if ($piutang) {
                    if ($transaksi->kategori_transaksi == 'Memberi Pinjaman') {
                        $piutang->nominal_piutang += $transaksi->nominal;
                        $piutang->sisa_piutang += $transaksi->nominal;
                        $piutang->status = 'Belum Lunas';
                    } elseif ($transaksi->kategori_transaksi == 'Orang Membayar Hutang') {
                        $piutang->sisa_piutang -= $transaksi->nominal;
                        if ($piutang->sisa_piutang <= 0) {
                            $piutang->sisa_piutang = 0;
                            $piutang->status = 'Lunas';
                        }
                    }
                    $piutang->save();
                }
            }

            // 3. LOGIKA BARU: OTOMATISASI KE TABEL HUTANG
            if ($transaksi->hutang_id) {
                $hutang = Hutang::find($transaksi->hutang_id);
                if ($hutang) {
                    if ($transaksi->kategori_transaksi == 'Menerima Pinjaman') {
                        // Jika nambah ngutang lagi: Tambah sisa dan nominal awal
                        $hutang->nominal_hutang += $transaksi->nominal;
                        $hutang->sisa_hutang += $transaksi->nominal;
                        $hutang->status = 'Belum Lunas';
                    } elseif ($transaksi->kategori_transaksi == 'Membayar Hutang') {
                        // Jika nyicil/bayar hutang: Kurangi sisa hutang
                        $hutang->sisa_hutang -= $transaksi->nominal;

                        // Otomatis Lunas jika sisa 0
                        if ($hutang->sisa_hutang <= 0) {
                            $hutang->sisa_hutang = 0;
                            $hutang->status = 'Lunas';
                        }
                    }
                    $hutang->save();
                }
            }
            if (Auth::check()) {
                $user = Auth::user();
                // Lempar pengiriman email ke background job
                SendTransaksiNotificationJob::dispatch($transaksi, $user);
            }
        });
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dicatat dan Saldo otomatis diupdate!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_transaksi'    => 'required|in:Pemasukan,Pengeluaran',
            'kategori_transaksi' => 'required|string|max:100',
            'nominal'            => 'required|numeric|min:0',
            'tanggal_transaksi'  => 'required|date',
            'keterangan'         => 'nullable|string',
            'piutang_id'         => 'nullable|exists:piutangs,id',
            'hutang_id'          => 'nullable|exists:hutangs,id',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // --- KEMBALIKAN SALDO PIUTANG LAMA SEBELUM DIUPDATE ---
        if ($transaksi->piutang_id) {
            $piutangLama = Piutang::find($transaksi->piutang_id);
            if ($piutangLama) {
                if ($transaksi->kategori_transaksi == 'Memberi Pinjaman') {
                    $piutangLama->nominal_piutang -= $transaksi->nominal;
                    $piutangLama->sisa_piutang -= $transaksi->nominal;
                } elseif ($transaksi->kategori_transaksi == 'Orang Membayar Hutang') {
                    $piutangLama->sisa_piutang += $transaksi->nominal;
                    $piutangLama->status = 'Belum Lunas';
                }
                $piutangLama->save();
            }
        }

        // --- KEMBALIKAN SALDO HUTANG LAMA SEBELUM DIUPDATE ---
        if ($transaksi->hutang_id) {
            $hutangLama = Hutang::find($transaksi->hutang_id);
            if ($hutangLama) {
                if ($transaksi->kategori_transaksi == 'Menerima Pinjaman') {
                    $hutangLama->nominal_hutang -= $transaksi->nominal;
                    $hutangLama->sisa_hutang -= $transaksi->nominal;
                } elseif ($transaksi->kategori_transaksi == 'Membayar Hutang') {
                    $hutangLama->sisa_hutang += $transaksi->nominal;
                    $hutangLama->status = 'Belum Lunas';
                }
                $hutangLama->save();
            }
        }

        $data = $request->all();

        // Validasi pembersihan ID berdasarkan Kategori
        if (!in_array($data['kategori_transaksi'], ['Orang Membayar Hutang', 'Memberi Pinjaman'])) {
            $data['piutang_id'] = null;
        }
        if (!in_array($data['kategori_transaksi'], ['Membayar Hutang', 'Menerima Pinjaman'])) {
            $data['hutang_id'] = null;
        }

        // --- UPDATE DATA TRANSAKSI ---
        $transaksi->update($data);

        // --- TERAPKAN SALDO PIUTANG YANG BARU ---
        if ($transaksi->piutang_id) {
            $piutangBaru = Piutang::find($transaksi->piutang_id);
            if ($piutangBaru) {
                if ($transaksi->kategori_transaksi == 'Memberi Pinjaman') {
                    $piutangBaru->nominal_piutang += $transaksi->nominal;
                    $piutangBaru->sisa_piutang += $transaksi->nominal;
                    $piutangBaru->status = 'Belum Lunas';
                } elseif ($transaksi->kategori_transaksi == 'Orang Membayar Hutang') {
                    $piutangBaru->sisa_piutang -= $transaksi->nominal;
                    if ($piutangBaru->sisa_piutang <= 0) {
                        $piutangBaru->sisa_piutang = 0;
                        $piutangBaru->status = 'Lunas';
                    }
                }
                $piutangBaru->save();
            }
        }

        // --- TERAPKAN SALDO HUTANG YANG BARU ---
        if ($transaksi->hutang_id) {
            $hutangBaru = Hutang::find($transaksi->hutang_id);
            if ($hutangBaru) {
                if ($transaksi->kategori_transaksi == 'Menerima Pinjaman') {
                    $hutangBaru->nominal_hutang += $transaksi->nominal;
                    $hutangBaru->sisa_hutang += $transaksi->nominal;
                    $hutangBaru->status = 'Belum Lunas';
                } elseif ($transaksi->kategori_transaksi == 'Membayar Hutang') {
                    $hutangBaru->sisa_hutang -= $transaksi->nominal;
                    if ($hutangBaru->sisa_hutang <= 0) {
                        $hutangBaru->sisa_hutang = 0;
                        $hutangBaru->status = 'Lunas';
                    }
                }
                $hutangBaru->save();
            }
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi dan Saldo berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // --- KEMBALIKAN SALDO PIUTANG JIKA TRANSAKSI DIHAPUS ---
        if ($transaksi->piutang_id) {
            $piutang = Piutang::find($transaksi->piutang_id);
            if ($piutang) {
                if ($transaksi->kategori_transaksi == 'Memberi Pinjaman') {
                    $piutang->nominal_piutang -= $transaksi->nominal;
                    $piutang->sisa_piutang -= $transaksi->nominal;
                } elseif ($transaksi->kategori_transaksi == 'Orang Membayar Hutang') {
                    $piutang->sisa_piutang += $transaksi->nominal;
                    $piutang->status = 'Belum Lunas';
                }
                $piutang->save();
            }
        }

        // --- KEMBALIKAN SALDO HUTANG JIKA TRANSAKSI DIHAPUS ---
        if ($transaksi->hutang_id) {
            $hutang = Hutang::find($transaksi->hutang_id);
            if ($hutang) {
                if ($transaksi->kategori_transaksi == 'Menerima Pinjaman') {
                    $hutang->nominal_hutang -= $transaksi->nominal;
                    $hutang->sisa_hutang -= $transaksi->nominal;
                } elseif ($transaksi->kategori_transaksi == 'Membayar Hutang') {
                    $hutang->sisa_hutang += $transaksi->nominal;
                    $hutang->status = 'Belum Lunas';
                }
                $hutang->save();
            }
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus dan saldo telah dikembalikan!');
    }
}
