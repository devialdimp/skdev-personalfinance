@extends('layout.app')

@section('content')
    <section class="content">
        <div class="container-fluid px-3 px-md-4 pb-5 mt-3">

            {{-- Header Section --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                <div>
                    <h2 class="h4 fw-bold text-dark mb-1">
                        <i class="fas fa-file-invoice-dollar me-2"></i>Data Hutang
                    </h2>
                    <p class="text-secondary small mb-0">
                        Kelola pencatatan data hutang atau pinjaman beserta statusnya.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('transaksi.index') }}"
                        class="btn btn-light border btn-sm px-2 py-1 rounded-2 fw-medium d-flex align-items-center gap-1">
                        <i class="bi bi-cash-stack"></i>
                        <span style="font-size: 0.75rem;">Kas</span>
                    </a>

                    <button class="btn btn-primary btn-sm px-3 py-1 rounded fw-medium shadow-sm text-nowrap"
                        data-bs-toggle="modal" data-bs-target="#modalTambahHutang">
                        <i class="bi bi-plus-lg"></i>
                        <span class="small">Hutang</span>
                    </button>

                </div>

            </div>

            {{-- Card Tabel Terpadu dengan Pencarian & Filter --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h6 class="fw-bold mb-0 text-nowrap">
                            <i class="fas fa-list me-1"></i> Daftar Hutang
                        </h6>
                        <span
                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded px-2 py-1 small">
                            {{ $hutangs->total() }} Data
                        </span>

                        {{-- INI TAMBAHAN BADGE TOTAL SISA HUTANG --}}
                        <span
                            class="badge bg-danger-subtle text-danger border border-danger-subtle rounded px-2 py-1 small">
                            Total Hutang: Rp. {{ number_format($totalSisaHutang, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Form Pencarian & Filter --}}
                    <form action="{{ route('hutang.index') }}" method="GET"
                        class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2 m-0 ms-xl-auto">

                        <div class="input-group input-group-sm" style="width: 250px;">
                            <span class="input-group-text bg-light border-secondary-subtle">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control border-secondary-subtle" placeholder="Cari Pinjaman, Jenis...">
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
                            <a href="{{ route('hutang.index') }}"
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
                                    <th class="py-3 fw-semibold">Informasi Pinjaman</th>
                                    <th class="py-3 fw-semibold">Nominal & Cicilan</th>
                                    <th class="py-3 fw-semibold">Pinjam - Tempo</th>
                                    <th class="py-3 fw-semibold">Sisa Hutang</th>
                                    <th class="py-3 fw-semibold">Status</th>
                                    <th class="pe-3 py-3 fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse ($hutangs as $index => $hutang)
                                    <tr class="border-bottom">
                                        <td class="text-center text-muted ps-3 py-3">
                                            {{ $hutangs->firstItem() + $index }}.
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block fw-semibold text-dark">{{ $hutang->nama_pinjaman }}</span>
                                            <span class="small text-secondary"><i
                                                    class="bi bi-tag me-1"></i>{{ $hutang->jenis }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block fw-semibold text-success">Rp.
                                                {{ number_format($hutang->nominal_hutang, 0, ',', '.') }}</span>
                                            <span class="small text-secondary">Cicilan: Rp.
                                                {{ number_format($hutang->cicilan, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block text-dark small"><i
                                                    class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($hutang->tanggal_pinjam)->translatedFormat('d M Y') }}</span>
                                            @if ($hutang->jatuh_tempo)
                                                <span class="small text-danger"><i
                                                        class="bi bi-calendar-x me-1"></i>{{ \Carbon\Carbon::parse($hutang->jatuh_tempo)->translatedFormat('d M Y') }}</span>
                                            @else
                                                <span class="small text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <span class="d-block fw-semibold text-danger">Rp.
                                                {{ number_format($hutang->sisa_hutang, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="py-3">
                                            @if ($hutang->status == 'Lunas')
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Lunas</span>
                                            @else
                                                <span
                                                    class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Belum
                                                    Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3 py-3">
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-sm btn-light border rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                                    style="width: 32px; height: 32px;">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>

                                                <ul
                                                    class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 p-1">

                                                    {{-- Edit --}}
                                                    <li>
                                                        <button
                                                            class="dropdown-item d-flex align-items-center gap-2 rounded-2"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditHutang{{ $hutang->id }}">
                                                            <i class="fas fa-pen text-warning" style="width:16px;"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                    </li>

                                                    {{-- Divider --}}
                                                    <li>
                                                        <hr class="dropdown-divider my-1">
                                                    </li>

                                                    {{-- Delete --}}
                                                    <li>
                                                        <form action="{{ route('hutang.destroy', $hutang->id) }}"
                                                            method="POST" class="form-delete"
                                                            data-name="{{ $hutang->nama_pinjaman }}"
                                                            data-title="Hapus Hutang"
                                                            data-text="Data hutang akan dihapus permanen.">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="dropdown-item d-flex align-items-center gap-2 text-danger rounded-2">
                                                                <i class="fas fa-trash" style="width:16px;"></i>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Modal Edit Hutang --}}
                                    <div class="modal fade" id="modalEditHutang{{ $hutang->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content border-0 rounded-4 shadow">
                                                <form action="{{ route('hutang.update', $hutang->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                                                        <h6 class="fw-bold mb-0 text-primary">
                                                            <i class="fas fa-edit me-2"></i>Edit Data Hutang
                                                        </h6>
                                                        <button type="button" class="btn-close shadow-none"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body px-4 pt-2 pb-3">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Nama Pinjaman /
                                                                    Kreditur</label>
                                                                <input type="text" name="nama_pinjaman"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $hutang->nama_pinjaman }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Jenis Pinjaman</label>
                                                                <select name="jenis"
                                                                    class="form-select bg-light border-secondary-subtle rounded-3"
                                                                    required>
                                                                    <option value="Pinjaman Online"
                                                                        {{ $hutang->jenis == 'Pinjaman Online' ? 'selected' : '' }}>
                                                                        Pinjaman Online</option>
                                                                    <option value="Pinjaman Pribadi"
                                                                        {{ $hutang->jenis == 'Pinjaman Pribadi' ? 'selected' : '' }}>
                                                                        Pinjaman Pribadi</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Nominal (Rp)</label>
                                                                <input type="number" name="nominal_hutang"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $hutang->nominal_hutang }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Cicilan Per Bulan
                                                                    (Rp)
                                                                </label>
                                                                <input type="number" name="cicilan"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $hutang->cicilan }}" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Tanggal Pinjam</label>
                                                                <input type="date" name="tanggal_pinjam"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $hutang->tanggal_pinjam }}" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Jatuh Tempo</label>
                                                                <input type="date" name="jatuh_tempo"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                                                    value="{{ $hutang->jatuh_tempo }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Status</label>
                                                                <select name="status"
                                                                    class="form-select bg-light border-secondary-subtle rounded-3"
                                                                    required>
                                                                    <option value="Belum Lunas"
                                                                        {{ $hutang->status == 'Belum Lunas' ? 'selected' : '' }}>
                                                                        Belum Lunas</option>
                                                                    <option value="Lunas"
                                                                        {{ $hutang->status == 'Lunas' ? 'selected' : '' }}>
                                                                        Lunas</option>
                                                                </select>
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
                                                <span class="small text-muted">Belum ada pencatatan hutang.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $hutangs->links('pagination.pagination-mini') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Tambah Hutang --}}
    <div class="modal fade" id="modalTambahHutang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('hutang.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                        <h6 class="fw-bold mb-0 text-primary">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Data Hutang
                        </h6>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 pt-2 pb-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Nama
                                    Pinjaman / Kreditur</label>
                                <input type="text" name="nama_pinjaman"
                                    class="form-control bg-light border-secondary-subtle rounded-3"
                                    placeholder="Contoh: Shopee Paylater / BCA..." required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Jenis
                                    Pinjaman</label>
                                <select name="jenis" class="form-select bg-light border-secondary-subtle rounded-3"
                                    required>
                                    <option value="" selected disabled>Pilih Jenis...</option>
                                    <option value="Pinjaman Online">Pinjaman Online</option>
                                    <option value="Pinjaman Pribadi">Pinjaman Pribadi</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Nominal
                                    (Rp)</label>
                                <input type="number" name="nominal_hutang"
                                    class="form-control bg-light border-secondary-subtle rounded-3" placeholder="0"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Cicilan
                                    Per Bulan (Rp)</label>
                                <input type="number" name="cicilan"
                                    class="form-control bg-light border-secondary-subtle rounded-3" placeholder="0"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Tanggal
                                    Pinjam</label>
                                <input type="date" name="tanggal_pinjam"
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
