<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Peminjam::query();

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_peminjam', 'like', "%{$search}%")
                ->orWhere('nohp_peminjam', 'like', "%{$search}%");
        }

        // Fitur Sorting
        if ($request->sort == 'terlama') {
            $query->oldest();
        } else {
            $query->latest();
        }

        // Pagination dengan mempertahankan parameter query URL (search/sort)
        $peminjams = $query->paginate(10)->withQueryString();

        return view('peminjam.data_peminjam', compact('peminjams')); // Sesuaikan dengan path folder view-mu
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tidak dipakai karena menggunakan Modal di index
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'nohp_peminjam' => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        Peminjam::create($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Tidak dipakai karena form edit berada di Modal index
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'nohp_peminjam' => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        $peminjam = Peminjam::findOrFail($id);
        $peminjam->update($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjam = Peminjam::findOrFail($id);

        // Hapus data peminjam
        $peminjam->delete();

        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil dihapus!');
    }
}
