@extends('layout.app')

@section('content')
    <section class="content">
        <div class="container-fluid px-3 px-md-4 pb-5 mt-3">

            {{-- Header Section --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="h4 fw-bold text-dark mb-1">
                        <i class="fas fa-hand-holding-usd me-2"></i>Data Piutang
                    </h2>
                    <p class="text-secondary small mb-0">
                        Kelola pencatatan piutang (uang yang dipinjamkan ke pihak lain).
                    </p>
                </div>
                {{-- Action Button --}}
                <div class="d-flex flex-wrap gap-1">

                    <a href="{{ route('transaksi.index') }}"
                        class="btn btn-light border btn-sm px-2 py-1 rounded-2 fw-medium d-flex align-items-center gap-1">
                        <i class="bi bi-cash-stack"></i>
                        <span style="font-size: 0.75rem;">Kas</span>
                    </a>

                    <a href="{{ route('peminjam.index') }}"
                        class="btn btn-light border btn-sm px-2 py-1 rounded-2 fw-medium d-flex align-items-center gap-1">
                        <i class="bi bi-people"></i>
                        <span style="font-size: 0.75rem;">Peminjam</span>
                    </a>

                    <button class="btn btn-primary btn-sm px-3 py-1 rounded-2 shadow-sm d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#modalTambahPiutang">
                        <i class="bi bi-plus-lg"></i>
                        <span style="font-size: 0.75rem;">Piutang</span>
                    </button>

                </div>
            </div>

            {{-- Card Tabel Terpadu --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">

                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h6 class="fw-bold mb-0 text-nowrap">
                            <i class="fas fa-list me-1"></i> Daftar Piutang
                        </h6>
                        <span
                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded px-2 py-1 small">
                            {{ $piutangs->total() }} Piutang
                        </span>

                        {{-- INI TAMBAHAN BADGE TOTAL SISA HUTANG --}}
                        <span
                            class="badge bg-success-subtle text-dark border border-success-subtle rounded px-2 py-1 small">
                            Total Piutang: Rp. {{ number_format($totalSisaPiutang, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Form Pencarian & Filter --}}
                    <form action="{{ route('piutang.index') }}" method="GET"
                        class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2 m-0 ms-xl-auto">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <span class="input-group-text bg-light border-secondary-subtle">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control border-secondary-subtle" placeholder="Cari Peminjam, Keterangan...">
                        </div>
                        <select name="sort" class="form-select form-select-sm border-secondary-subtle text-secondary"
                            style="width: 140px;">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        </select>
                        <button type="submit" class="btn btn-dark btn-sm rounded-2 px-3 shadow-sm text-nowrap">
                            <i class="bi bi-filter"></i>
                        </button>
                        @if (request('search') || request('sort') == 'terlama')
                            <a href="{{ route('piutang.index') }}"
                                class="btn btn-sm btn-outline-danger shadow-sm rounded-2 px-2" title="Reset Pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </form>
                </div>

                <div class="card-body p-0 px-4 pb-4">
                    <div class="table-responsive rounded border">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light small text-uppercase text-muted" style="font-size: 0.8rem;">
                                <tr>
                                    <th class="ps-3 py-3 fw-semibold text-center" style="width: 5%">No.</th>
                                    <th class="py-3 fw-semibold">Peminjam</th>
                                    <th class="py-3 fw-semibold">Nominal Piutang</th>
                                    <th class="py-3 fw-semibold">Pinjam - Tempo</th>
                                    <th class="py-3 fw-semibold">Sisa Piutang</th>
                                    <th class="py-3 fw-semibold">Keterangan</th>
                                    <th class="py-3 fw-semibold">Status</th>
                                    <th class="py-3 fw-semibold text-center" style="width: 5%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse ($piutangs as $index => $piutang)
                                    <tr class="border-bottom">
                                        <td class="text-center text-muted ps-3 py-3">
                                            {{ $piutangs->firstItem() + $index }}.
                                        </td>
                                        <td class="py-3">
                                            <span
                                                class="d-block fw-semibold text-dark">{{ $piutang->peminjam->nama_peminjam ?? 'Peminjam Dihapus' }}</span>
                                            <span
                                                class="small text-secondary"></i>{{ $piutang->peminjam->nohp_peminjam ?? '-' }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block fw-semibold text-success">Rp.
                                                {{ number_format($piutang->nominal_piutang, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block text-dark small"><i
                                                    class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($piutang->tanggal_meminjam)->translatedFormat('d M Y') }}</span>
                                            @if ($piutang->jatuh_tempo)
                                                <span class="small text-danger"><i
                                                        class="bi bi-calendar-x me-1"></i>{{ \Carbon\Carbon::parse($piutang->jatuh_tempo)->translatedFormat('d M Y') }}</span>
                                            @else
                                                <span class="small text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block fw-semibold text-danger">Rp.
                                                {{ number_format($piutang->sisa_piutang, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="py-3">
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalKeterangan{{ $piutang->id }}">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>

                                        <td class="py-3">
                                            @if ($piutang->status == 'Lunas')
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Lunas</span>
                                            @else
                                                <span
                                                    class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Belum
                                                    Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 py-3">
                                            <div class="dropdown">
                                                {{-- Tombol Trigger Dropdown (Titik Tiga) --}}
                                                <button
                                                    class="btn btn-sm btn-light rounded-pill shadow-none border border-1 text-dark"
                                                    type="button" id="dropdownMenuButton{{ $piutang->id }}"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v px-1"></i>
                                                </button>

                                                {{-- Isi Menu Dropdown --}}
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 py-2"
                                                    aria-labelledby="dropdownMenuButton{{ $piutang->id }}"
                                                    style="font-size: 0.875rem; min-width: 180px;">

                                                    {{-- Tombol Cetak --}}
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-dark hover-bg-light"
                                                            href="{{ route('piutang.cetak_perjanjian', $piutang->id) }}"
                                                            target="_blank">
                                                            <i class="fas fa-file-pdf fa-fw text-info"></i> Cetak
                                                            Perjanjian
                                                        </a>
                                                    </li>

                                                    {{-- Tombol Edit --}}
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 py-2 text-dark hover-bg-light"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditPiutang{{ $piutang->id }}">
                                                            <i class="fas fa-pen fa-fw text-warning"></i> Edit Piutang
                                                        </button>
                                                    </li>

                                                    {{-- Garis Pemisah (Divider) --}}
                                                    <li>
                                                        <hr class="dropdown-divider bg-light opacity-50 my-1">
                                                    </li>

                                                    {{-- Tombol Hapus --}}
                                                    <li>
                                                        <form action="{{ route('piutang.destroy', $piutang->id) }}"
                                                            method="POST" class="form-delete m-0"
                                                            data-name="Piutang atas nama {{ $piutang->peminjam->nama_peminjam ?? 'ini' }}"
                                                            data-title="Hapus Piutang"
                                                            data-text="Data piutang akan dihapus permanen.">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger hover-bg-light">
                                                                <i class="fas fa-trash fa-fw"></i> Hapus Data
                                                            </button>
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Modal Detail Keterangan --}}
                                    <div class="modal fade" id="modalKeterangan{{ $piutang->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 rounded-4 shadow">

                                                <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                                                    <h6 class="fw-bold mb-0 text-primary">
                                                        <i class="bi bi-card-text me-2"></i>Detail Keterangan
                                                    </h6>
                                                    <button type="button" class="btn-close shadow-none"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body px-4 pt-2 pb-3">
                                                    <div class="p-3 bg-light rounded-3 border">
                                                        <span class="text-dark" style="font-size: 0.95rem;">
                                                            {{ $piutang->keterangan ?: 'Tidak ada keterangan.' }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="modal-footer border-top-0 pb-4 px-4 pt-0">
                                                    <button type="button" class="btn btn-secondary px-4 py-2 rounded-3"
                                                        data-bs-dismiss="modal">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    {{-- Modal Edit Piutang --}}
                                    <div class="modal fade" id="modalEditPiutang{{ $piutang->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content border-0 rounded-4 shadow">
                                                <form action="{{ route('piutang.update', $piutang->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                                                        <h6 class="fw-bold mb-0 text-primary">
                                                            <i class="fas fa-edit me-2"></i>Edit Data Piutang
                                                        </h6>
                                                        <button type="button" class="btn-close shadow-none"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body px-4 pt-2 pb-3">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Pilih Peminjam</label>
                                                                <select name="peminjam_id"
                                                                    class="form-select bg-light border-secondary-subtle rounded-3"
                                                                    required>
                                                                    <option value="" disabled>-- Pilih Data Peminjam
                                                                        --</option>
                                                                    @foreach ($listPeminjam as $peminjam)
                                                                        <option value="{{ $peminjam->id }}"
                                                                            {{ $piutang->peminjam_id == $peminjam->id ? 'selected' : '' }}>
                                                                            {{ $peminjam->nama_peminjam }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Nominal Piutang
                                                                    (Rp)
                                                                </label>
                                                                <input type="number" name="nominal_piutang"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $piutang->nominal_piutang }}" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Tanggal Meminjam</label>
                                                                <input type="date" name="tanggal_meminjam"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $piutang->tanggal_meminjam }}" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Jatuh Tempo</label>
                                                                <input type="date" name="jatuh_tempo"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $piutang->jatuh_tempo }}">
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Status</label>
                                                                <select name="status"
                                                                    class="form-select bg-light border-secondary-subtle rounded-3"
                                                                    required>
                                                                    <option value="Belum Lunas"
                                                                        {{ $piutang->status == 'Belum Lunas' ? 'selected' : '' }}>
                                                                        Belum Lunas</option>
                                                                    <option value="Lunas"
                                                                        {{ $piutang->status == 'Lunas' ? 'selected' : '' }}>
                                                                        Lunas</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-12">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Keterangan</label>
                                                                <textarea name="keterangan" class="form-control bg-light border-secondary-subtle rounded-3" rows="2">{{ $piutang->keterangan }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer border-top-0 pb-4 px-4 pt-0 mt-2">
                                                        <button type="button"
                                                            class="btn btn-light border-secondary-subtle px-4 py-2 rounded fw-medium"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit"
                                                            class="btn btn-warning px-4 py-2 rounded shadow-sm">Perbarui
                                                            Data <i class="fas fa-check ms-1"></i></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <i class="fas fa-folder-open fs-3 text-secondary mb-2 opacity-50"></i>
                                                <span class="small text-muted">Belum ada pencatatan piutang.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $piutangs->links('pagination.pagination-mini') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Tambah Piutang --}}
    <div class="modal fade" id="modalTambahPiutang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('piutang.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Data Piutang
                        </h6>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 pt-2 pb-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Pilih
                                    Peminjam</label>
                                <select name="peminjam_id" class="form-select bg-light border-secondary-subtle rounded-3"
                                    required>
                                    <option value="" selected disabled>-- Pilih Data Peminjam --</option>
                                    @foreach ($listPeminjam as $peminjam)
                                        <option value="{{ $peminjam->id }}">{{ $peminjam->nama_peminjam }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Nominal
                                    Piutang (Rp)</label>
                                <input type="number" name="nominal_piutang"
                                    class="form-control bg-light border-secondary-subtle rounded-3" placeholder="0"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Tanggal
                                    Meminjam</label>
                                <input type="date" name="tanggal_meminjam"
                                    class="form-control bg-light border-secondary-subtle rounded-3" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Jatuh
                                    Tempo</label>
                                <input type="date" name="jatuh_tempo"
                                    class="form-control bg-light border-secondary-subtle rounded-3">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark mb-2"
                                    style="font-size: 0.85rem;">Status</label>
                                <select name="status" class="form-select bg-light border-secondary-subtle rounded-3"
                                    required>
                                    <option value="Belum Lunas" selected>Belum Lunas</option>
                                    <option value="Lunas">Lunas</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark mb-2"
                                    style="font-size: 0.85rem;">Keterangan</label>
                                <textarea name="keterangan" class="form-control bg-light border-secondary-subtle rounded-3" rows="2"
                                    placeholder="Catatan tambahan (opsional)..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pb-4 px-4 pt-0 mt-2">
                        <button type="button" class="btn btn-light border-secondary-subtle px-4 py-2 rounded-3 fw-medium"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-medium shadow-sm">Simpan Data
                            <i class="fas fa-save ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
