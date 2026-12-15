@extends('layout.app')

@section('content')
    <section class="content">
        <div class="container-fluid px-3 py-4">

            {{-- 1. Header & Saldo Section --}}
            <div class="row align-items-center mb-4 g-3">
                <div class="col-12 col-md-6">
                    <h4 class="fw-bold text-dark mb-1">
                        <i class="fas fa-wallet me-2"></i>Data Transaksi
                    </h4>
                    <p class="text-secondary small mb-0">
                        Kelola semua arus kas masuk dan keluar (SKDev).
                    </p>
                </div>

                <div class="col-12 col-md-6 text-md-end">
                    <div
                        class="d-inline-flex align-items-center bg-white p-2 px-3 rounded-4 shadow-sm border border-secondary-subtle">

                        {{-- Tambahan Total Transaksi --}}
                        <div class="text-start me-3 pe-3 border-end border-secondary-subtle">
                            <small class="d-block text-muted fw-bold text-uppercase"
                                style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                Total Transaksi
                            </small>
                            <span class="fs-6 fw-bold text-dark">
                                {{ $transaksis->total() }} Transaksi
                            </span>
                        </div>

                        <div class="text-start me-3">
                            <small class="d-block text-muted fw-bold text-uppercase"
                                style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                Saldo Saat Ini
                            </small>
                            <span class="fs-5 fw-bolder {{ $saldoAkhir < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="vr mx-2 text-secondary"></div>
                        <button
                            class="btn btn-primary rounded-circle shadow-sm ms-2 d-flex align-items-center justify-content-center"
                            style="width: 38px; height: 38px;" data-bs-toggle="modal" data-bs-target="#modalTambahTransaksi"
                            title="Tambahkan Transaksi">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 2. Toolbar: Action Buttons & Filter --}}
            <div class="row align-items-center justify-content-between mb-3 g-3">

                {{-- Action Group --}}
                <div class="col-12 col-md-auto">
                    <div class="btn-group w-100 shadow-sm" role="group">
                        <a href="{{ route('hutang.index') }}" class="btn btn-outline-danger btn-sm fw-medium px-3">
                            <i class="bi bi-receipt"></i> <span class="ms-1">Hutang</span>
                        </a>
                        <a href="{{ route('piutang.index') }}" class="btn btn-outline-success btn-sm fw-medium px-3">
                            <i class="fas fa-hand-holding-usd"></i> <span class="ms-1">Piutang</span>
                        </a>
                        <a href="{{ route('monlap.index') }}" class="btn btn-outline-primary btn-sm fw-medium px-3">
                            <i class="bi bi-graph-up"></i> <span class="ms-1">Monitoring</span>
                        </a>
                    </div>
                </div>

                {{-- Filter & Search Form --}}
                <div class="col-12 col-md-auto">
                    <form action="{{ route('transaksi.index') }}" method="GET"
                        class="d-flex flex-wrap flex-sm-nowrap align-items-center gap-2 m-0 justify-content-start justify-content-md-end">

                        {{-- Input Search --}}
                        <div class="input-group input-group-sm shadow-sm flex-grow-1 flex-md-grow-0"
                            style="min-width: 200px; max-width: 300px;">
                            <span class="input-group-text bg-white border-secondary-subtle">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control border-secondary-subtle border-start-0 ps-0 shadow-none"
                                placeholder="Cari transaksi...">
                        </div>

                        {{-- Select Sort --}}
                        <select name="sort"
                            class="form-select form-select-sm border-secondary-subtle shadow-sm w-auto text-secondary shadow-none flex-shrink-0">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        </select>

                        {{-- Action Buttons (Filter & Reset) --}}
                        <div class="d-flex gap-2 flex-shrink-0">
                            <button type="submit" class="btn btn-dark btn-sm shadow-sm px-3"
                                title="Terapkan Pencarian & Filter">
                                <i class="bi bi-funnel-fill"></i>
                            </button>

                            {{-- Tombol Reset Selalu Tampil --}}
                            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-danger shadow-sm px-3"
                                title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <br>

            {{-- 3. Data Table Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        {{-- Menggunakan table-sm untuk tampilan yang lebih compact --}}
                        <table class="table table-sm table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.85rem;">
                                <tr>
                                    <th class="ps-4 py-3 text-center" width="5%">No.</th>
                                    <th class="py-3">Tipe & Kategori</th>
                                    <th class="py-3">Nominal</th>
                                    <th class="py-3">Keterangan</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="pe-4 py-3 ">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0" style="font-size: 0.85rem;">
                                @forelse ($transaksis as $index => $tx)
                                    <tr>
                                        <td class="text-center text-muted ps-4 py-2">
                                            {{ $transaksis->firstItem() + $index }}.
                                        </td>
                                        <td class="py-2">
                                            @if ($tx->jenis_transaksi == 'Pemasukan')
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 mb-1 rounded-pill">
                                                    <i class="fas fa-arrow-down" style="font-size: 0.65rem;"></i> Pemasukan
                                                </span>
                                            @else
                                                <span
                                                    class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 mb-1 rounded-pill">
                                                    <i class="fas fa-arrow-up" style="font-size: 0.65rem;"></i> Pengeluaran
                                                </span>
                                            @endif
                                            <span
                                                class="d-block fw-semibold text-dark mt-1">{{ $tx->kategori_transaksi }}</span>
                                        </td>
                                        <td
                                            class="py-2 fw-bold {{ $tx->jenis_transaksi == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                            {{ $tx->jenis_transaksi == 'Pemasukan' ? '+' : '-' }} Rp.
                                            {{ number_format($tx->nominal, 0, ',', '.') }}
                                        </td>
                                        <td class="py-2">
                                            @if (
                                                ($tx->kategori_transaksi == 'Orang Membayar Hutang' || $tx->kategori_transaksi == 'Memberi Pinjaman') &&
                                                    $tx->piutang)
                                                <span class="d-block text-dark fw-bold mb-1">
                                                    <i class="fas fa-user-circle text-primary me-1"></i>
                                                    {{ $tx->piutang->peminjam->nama_peminjam ?? '-' }}
                                                </span>
                                            @elseif($tx->kategori_transaksi == 'Membayar Hutang' && $tx->hutang)
                                                <span class="d-block text-dark fw-bold mb-1">
                                                    <i class="fas fa-file-invoice text-warning me-1"></i>
                                                    {{ $tx->hutang->nama_pinjaman ?? '-' }}
                                                </span>
                                            @endif
                                            <span class="text-secondary text-truncate d-inline-block"
                                                style="max-width: 200px;" title="{{ $tx->keterangan }}">
                                                {{ $tx->keterangan ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-secondary">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ \Carbon\Carbon::parse($tx->tanggal_transaksi)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class=" pe-3 py-3">
                                            <div class="dropdown">
                                                {{-- Tombol Pemicu Dropdown --}}
                                                <button
                                                    class="btn btn-sm btn-light rounded-pill shadow-none border border-1 text-dark"
                                                    type="button" id="dropdownMenuTx{{ $tx->id }}"
                                                    data-bs-toggle="dropdown" aria-expanded="false" title="Aksi">
                                                    <i class="fas fa-ellipsis-v px-1"></i>
                                                </button>

                                                {{-- Isi Menu Dropdown --}}
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
                                                    aria-labelledby="dropdownMenuTx{{ $tx->id }}">
                                                    {{-- Tombol Hapus --}}
                                                    <li>
                                                        <form action="{{ route('transaksi.destroy', $tx->id) }}"
                                                            method="POST" class="d-inline form-delete m-0"
                                                            data-name="Transaksi ini" data-title="Hapus Transaksi"
                                                            data-text="Menghapus transaksi ini akan mempengaruhi total saldo Anda.">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="dropdown-item text-danger fw-medium">
                                                                <i class="fas fa-trash-alt me-2"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="bi bi-inbox fs-2 mb-2 opacity-50"></i>
                                                <span>Belum ada transaksi tercatat.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Pagination Pagination --}}
                @if ($transaksis->hasPages())
                    <div class="card-footer bg-white border-top-0 pt-3 pb-2 px-4">
                        {{ $transaksis->links('pagination.pagination-mini') }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Modal Tambah Transaksi --}}
    <div class="modal fade" id="modalTambahTransaksi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <form action="{{ route('transaksi.store') }}" method="POST" class="form-transaksi">
                    @csrf
                    {{-- Header yang lebih clean --}}
                    <div class="modal-header border-0 pt-4 px-4 pb-2">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="fas fa-plus-circle text-primary"></i>
                            </div>
                            Catat Transaksi
                        </h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <div class="row g-3">
                            {{-- Jenis & Kategori --}}
                            <div class="col-sm-6">
                                <label class="form-label text-muted small fw-bold mb-1">Jenis Arus Kas</label>
                                <select name="jenis_transaksi"
                                    class="form-select border-secondary-subtle select-jenis shadow-none py-2 rounded-3"
                                    required>
                                    <option value="" selected disabled>-- Pilih Jenis --</option>
                                    <option value="Pemasukan">Pemasukan (Masuk)</option>
                                    <option value="Pengeluaran">Pengeluaran (Keluar)</option>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label text-muted small fw-bold mb-1">Kategori</label>
                                <select name="kategori_transaksi"
                                    class="form-select border-secondary-subtle select-kategori shadow-none py-2 rounded-3"
                                    required disabled>
                                    <option value="" selected disabled>Pilih Jenis Dulu...</option>
                                </select>
                            </div>

                            {{-- Hidden Boxes (Piutang/Hutang) dengan sedikit animasi visual nanti via JS --}}
                            <div class="col-12 box-piutang d-none">
                                <div class="p-3 bg-light rounded-3 border border-dashed">
                                    <label class="form-label text-dark small fw-bold mb-1">Pilih Data Piutang</label>
                                    <select name="piutang_id"
                                        class="form-select border-secondary-subtle select-input-piutang shadow-none">
                                        <option value="" selected disabled>-- Pilih Peminjam --</option>
                                        @foreach ($listPiutang as $piutang)
                                            <option value="{{ $piutang->id }}">
                                                {{ $piutang->peminjam->nama_peminjam ?? '-' }} (Sisa: Rp.
                                                {{ number_format($piutang->nominal_piutang, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 box-hutang d-none">
                                <div class="p-3 bg-light rounded-3 border border-dashed">
                                    <label class="form-label text-dark small fw-bold mb-1">Pilih Data Hutang (Bayar tagihan
                                        mana?)</label>
                                    <select name="hutang_id"
                                        class="form-select border-secondary-subtle select-input-hutang shadow-none">
                                        <option value="" selected disabled>-- Pilih Tagihan --</option>
                                        @foreach ($listHutang as $hutang)
                                            <option value="{{ $hutang->id }}">
                                                {{ $hutang->nama_pinjaman }} (Nominal: Rp.
                                                {{ number_format($hutang->nominal_hutang, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Nominal & Tanggal --}}
                            <div class="col-sm-6">
                                <label class="form-label text-muted small fw-bold mb-1">Nominal</label>
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-light border-secondary-subtle text-muted fw-bold">Rp</span>
                                    <input type="number" name="nominal"
                                        class="form-control border-secondary-subtle shadow-none py-2" placeholder="0"
                                        required>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label text-muted small fw-bold mb-1">Tanggal</label>
                                <input type="date" name="tanggal_transaksi"
                                    class="form-control border-secondary-subtle shadow-none py-2 rounded-3" required>
                            </div>

                            {{-- Keterangan --}}
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold mb-1">Keterangan</label>
                                <textarea name="keterangan" class="form-control border-secondary-subtle shadow-none rounded-3" rows="2"
                                    placeholder="Tambahkan Keterangan..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none fw-medium me-auto"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalTambahTransaksi');
            const selectJenis = modal.querySelector('.select-jenis');
            const selectKategori = modal.querySelector('.select-kategori');
            const boxPiutang = modal.querySelector('.box-piutang');
            const boxHutang = modal.querySelector('.box-hutang');

            const opsiPemasukan = `
            <option value="" selected disabled>-- Pilih Kategori --</option>
            <option value="Gaji">Gaji</option>
            <option value="Orang Membayar Hutang">Orang Membayar Hutang</option>
            <option value="Penjualan">Penjualan / Bisnis</option>
            <option value="Lainnya">Lainnya</option>`;

            const opsiPengeluaran = `
            <option value="" selected disabled>-- Pilih Kategori --</option>
            <option value="Belanja">Belanja / Kebutuhan</option>
            <option value="Membayar Hutang">Membayar Hutang</option>
            <option value="Memberi Pinjaman">Memberi Pinjaman</option>
            <option value="Lainnya">Lainnya</option>`;

            selectJenis.addEventListener('change', function() {
                selectKategori.disabled = false;
                selectKategori.innerHTML = this.value === 'Pemasukan' ? opsiPemasukan : opsiPengeluaran;
                // Trigger change untuk reset box piutang/hutang
                selectKategori.dispatchEvent(new Event('change'));
            });

            selectKategori.addEventListener('change', function() {
                const kategori = this.value;

                // Toggle Visibility dengan Class d-none
                boxPiutang.classList.toggle('d-none', !(kategori === 'Orang Membayar Hutang' || kategori ===
                    'Memberi Pinjaman'));
                boxHutang.classList.toggle('d-none', kategori !== 'Membayar Hutang');

                // Atur Required
                modal.querySelector('.select-input-piutang').required = !boxPiutang.classList.contains(
                    'd-none');
                modal.querySelector('.select-input-hutang').required = !boxHutang.classList.contains(
                    'd-none');
            });

            // Reset form saat modal ditutup agar tidak nyangkut
            modal.addEventListener('hidden.bs.modal', function() {
                modal.querySelector('form').reset();
                selectKategori.disabled = true;
                selectKategori.innerHTML = '<option value="">Pilih Jenis Dulu...</option>';
                boxPiutang.classList.add('d-none');
                boxHutang.classList.add('d-none');
            });
        });
    </script>
@endsection
