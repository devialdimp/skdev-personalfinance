@extends('layout.app')

@section('content')
    <section class="content">
        <div class="container-fluid px-3 px-md-4 pb-5 mt-3">

            {{-- Header Section --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                <div>
                    <h2 class="h4 fw-bold text-dark mb-1">
                        <i class="fas fa-users me-2"></i>Data Peminjam
                    </h2>
                    <p class="text-secondary small mb-0">
                        Kelola data informasi peminjam secara langsung.
                    </p>
                </div>

                {{-- Action Button --}}
                <div class="d-flex flex-wrap gap-1">

                    <a href="{{ route('transaksi.index') }}"
                        class="btn btn-light border btn-sm px-2 py-1 rounded-2 fw-medium d-flex align-items-center gap-1">
                        <i class="bi bi-cash-stack"></i>
                        <span style="font-size: 0.75rem;">Kas</span>
                    </a>

                    <a href="{{ route('piutang.index') }}"
                        class="btn btn-light border btn-sm px-2 py-1 rounded-2 fw-medium d-flex align-items-center gap-1">
                        <i class="bi bi-people"></i>
                        <span style="font-size: 0.75rem;">Piutang</span>
                    </a>

                    <button class="btn btn-primary btn-sm px-3 py-1 rounded fw-medium shadow-sm text-nowrap"
                        data-bs-toggle="modal" data-bs-target="#modalTambahPeminjam">
                        <i class="bi bi-person-plus me-1"></i>
                        <span class="small"> Peminjam</span>
                    </button>

                </div>

            </div>

            {{-- Card Tabel Terpadu dengan Pencarian & Filter --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <h6 class="fw-bold mb-0 text-nowrap">
                        <i class="fas fa-list me-1"></i> Daftar Peminjam
                    </h6>
                    <span class="badge bg-primary-subtle text-primary rounded px-2 py-1 small ms-1">
                        {{ $peminjams->total() }} Peminjam
                    </span>

                    {{-- Form Pencarian & Filter (Compact) --}}
                    <form action="{{ route('peminjam.index') }}" method="GET"
                        class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2 m-0 ms-xl-auto">

                        {{-- Input Pencarian --}}
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <span class="input-group-text bg-light border-secondary-subtle">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control border-secondary-subtle" placeholder="Cari Nama, HP...">
                        </div>

                        {{-- Dropdown Sort (Tanpa auto-submit) --}}
                        <select name="sort" class="form-select form-select-sm border-secondary-subtle text-secondary"
                            style="width: 140px;">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        </select>

                        {{-- Tombol Terapkan --}}
                        <button type="submit" class="btn btn-dark btn-sm rounded-2 px-3 shadow-sm text-nowrap">
                            <i class="bi bi-filter"></i>
                        </button>

                        {{-- Tombol Reset --}}
                        @if (request('search') || request('sort') == 'terlama')
                            <a href="{{ route('peminjam.index') }}"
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
                                    <th class="py-3 fw-semibold" style="width: 30%">Info Peminjam</th>
                                    <th class="py-3 fw-semibold" style="min-width: 250px; width: 40%;">Alamat</th>
                                    <th class="py-3 fw-semibold" style="min-width: 100px;">Tanggal Buat</th>
                                    <th class="pe-3 py-3 fw-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse ($peminjams as $index => $peminjam)
                                    <tr class="border-bottom">
                                        {{-- 1. Nomor --}}
                                        <td class="text-center text-muted ps-3 py-3">
                                            {{ $peminjams->firstItem() + $index }}.
                                        </td>

                                        {{-- 2. Info Peminjam (Nama + No HP digabung) --}}
                                        <td class="py-3">
                                            @php
                                                // Logika Inisial Nama & Random Warna
                                                $nameParts = explode(' ', trim($peminjam->nama_peminjam));
                                                $firstChar = substr($nameParts[0], 0, 1);
                                                $secondChar = isset($nameParts[1])
                                                    ? substr($nameParts[1], 0, 1)
                                                    : substr($peminjam->nama_peminjam, 1, 1);
                                                $initials = strtoupper($firstChar . $secondChar);

                                                $colors = [
                                                    'bg-primary text-white',
                                                    'bg-success text-white',
                                                    'bg-danger text-white',
                                                    'bg-warning text-dark',
                                                    'bg-info text-dark',
                                                    'bg-secondary text-white',
                                                    'bg-dark text-white',
                                                ];
                                                $colorIndex =
                                                    (strlen($peminjam->nama_peminjam) + ord($firstChar)) %
                                                    count($colors);
                                                $colorClass = $colors[$colorIndex];
                                            @endphp

                                            <div class="d-flex align-items-center gap-3">
                                                {{-- Avatar Inisial --}}
                                                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm {{ $colorClass }}"
                                                    style="width: 40px; height: 40px; font-size: 0.95rem; flex-shrink: 0;">
                                                    {{ $initials }}
                                                </div>
                                                {{-- Detail Teks --}}
                                                <div class="d-flex flex-column">
                                                    <span class="d-block fw-semibold text-dark text-truncate"
                                                        style="max-width: 200px;">
                                                        {{ $peminjam->nama_peminjam }}
                                                    </span>
                                                    <span class="text-secondary small">
                                                        </i>{{ $peminjam->nohp_peminjam }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- 3. Alamat (Diberi porsi ruang lebih lebar) --}}
                                        <td class="text-secondary py-3 text-wrap small" style="line-height: 1.5;">
                                            {{ $peminjam->alamat }}
                                        </td>

                                        {{-- 4. Tanggal Buat --}}
                                        <td class="text-secondary py-3 small">
                                            {{ $peminjam->created_at?->translatedFormat('d M Y, H:i') }}
                                        </td>

                                        {{-- 5. Aksi (Dropdown) --}}
                                        <td class="pe-3 py-3 text-center">
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-sm btn-light rounded-pill shadow-none border border-1 text-dark"
                                                    type="button" id="dropdownMenuPeminjam{{ $peminjam->id }}"
                                                    data-bs-toggle="dropdown" aria-expanded="false" title="Aksi">
                                                    <i class="fas fa-ellipsis-v px-1"></i>
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                                    aria-labelledby="dropdownMenuPeminjam{{ $peminjam->id }}">
                                                    <li>
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#modalEditPeminjam{{ $peminjam->id }}">
                                                            <i class="fas fa-pen text-warning me-2"></i> Edit Peminjam
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('peminjam.destroy', $peminjam->id) }}"
                                                            method="POST" class="form-delete m-0"
                                                            data-name="{{ $peminjam->nama_peminjam }}"
                                                            data-title="Hapus Peminjam"
                                                            data-text="Data peminjam akan dihapus dari sistem.">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash me-2"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Modal Edit Peminjam (Tetap Sama) --}}
                                    <div class="modal fade" id="modalEditPeminjam{{ $peminjam->id }}" tabindex="-1"
                                        aria-labelledby="modalEditPeminjamLabel{{ $peminjam->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content border-0 rounded-4 shadow">
                                                <form action="{{ route('peminjam.update', $peminjam->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                                                        <h6 class="fw-bold mb-0 text-primary"
                                                            id="modalEditPeminjamLabel{{ $peminjam->id }}">
                                                            <i class="fas fa-user-edit me-2"></i>Edit Data Peminjam
                                                        </h6>
                                                        <button type="button" class="btn-close shadow-none"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body px-4 pt-2 pb-3">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Nama Lengkap</label>
                                                                <input type="text" name="nama_peminjam"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2"
                                                                    value="{{ $peminjam->nama_peminjam }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Nomor HP</label>
                                                                <input type="text" name="nohp_peminjam"
                                                                    class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2"
                                                                    value="{{ $peminjam->nohp_peminjam }}" required>
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label fw-semibold text-dark mb-2"
                                                                    style="font-size: 0.85rem;">Alamat</label>
                                                                <textarea name="alamat" class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2" rows="2"
                                                                    required>{{ $peminjam->alamat }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0 pb-4 px-4 pt-0 mt-2">
                                                        <button type="button"
                                                            class="btn btn-light border-secondary-subtle px-4 py-2 rounded fw-medium"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit"
                                                            class="btn btn-warning px-4 py-2 rounded shadow-sm">
                                                            Perbarui Data <i class="fas fa-check ms-1"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        {{-- Colspan diubah menjadi 5 karena jumlah kolom berkurang 1 --}}
                                        <td colspan="5" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <i class="fas fa-folder-open fs-1 text-secondary mb-3 opacity-25"></i>
                                                <span class="fw-medium text-dark">Belum Ada Data</span>
                                                <span class="small text-muted mt-1">Data peminjam yang didaftarkan akan
                                                    muncul di sini.</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $peminjams->links('pagination.pagination-mini') }}
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Modal Tambah Peminjam --}}
    <div class="modal fade" id="modalTambahPeminjam" tabindex="-1" aria-labelledby="modalTambahPeminjamLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('peminjam.store') }}" method="POST">
                    @csrf

                    <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                        <h6 class="fw-bold mb-0 text-primary" id="modalTambahPeminjamLabel">
                            <i class="fas fa-user-plus me-2"></i>Tambah Data Peminjam
                        </h6>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body px-4 pt-2 pb-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_peminjam"
                                    class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2"
                                    placeholder="Masukkan nama..." required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark mb-2" style="font-size: 0.85rem;">Nomor
                                    HP</label>
                                <input type="text" name="nohp_peminjam"
                                    class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2"
                                    placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark mb-2"
                                    style="font-size: 0.85rem;">Alamat</label>
                                <textarea name="alamat" class="form-control bg-light border-secondary-subtle rounded-3 px-3 py-2" rows="2"
                                    placeholder="Masukkan alamat lengkap..." required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pb-4 px-4 pt-0 mt-2">
                        <button type="button" class="btn btn-light border-secondary-subtle px-4 py-2 rounded-3 fw-medium"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-medium shadow-sm">
                            Simpan Data <i class="fas fa-save ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
