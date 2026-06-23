<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;
use App\Models\DetailBuku;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->keyword;

        $dataBuku = Buku::with(['detail', 'kategori'])
                        ->when($search, function($query, $search){
                            return $query->where('judul', 'like', "%{$search}%")
                                ->orWhere('penulis', 'like', "%{$search}%")
                                ->orWhere('tahun_terbit', 'like', "%{$search}%")
                                ->orWhereHas('detail', function($q2) use ($search){
                                    $q2->where('isbn', 'like', "%{$search}%");
                                })
                                ->orWhereHas('kategori', function($q2) use ($search){
                                    $q2->where('nama_kategori', 'like', "%{$search}%");
                                });
                        })
                        ->orderBy('id', 'desc')
                        ->paginate(10)
                        ->withQueryString();

        return view('pages.buku.daftar-buku', compact('dataBuku'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('pages.buku.form-create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'judul' => 'required|min:5',
                'penulis' => 'required|min:5',
                'harga' => 'required|numeric',
                'tahun_terbit' => 'required|numeric',
                'kategori_id' => 'required|exists:kategori,id',
                'isbn' => 'required|string|unique:detail_buku,isbn',
                'jumlah_halaman' => 'required|integer|min:1',
            ],
            [
                'judul.required' => 'Judul buku wajib diisi!',
                'judul.min' => 'Judul minimal 5 karakter!',
                'penulis.required' => 'Penulis buku wajib diisi!',
                'penulis.min' => 'Penulis minimal 5 karakter!',
                'harga.required' => 'Harga wajib diisi!',
                'harga.numeric' => 'Harga harus berupa angka!',
                'tahun_terbit.required' => 'Tahun terbit wajib diisi!',
                'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka!',
                'kategori_id.required' => 'Kategori wajib dipilih!',
                'kategori_id.exists' => 'Kategori tidak valid!',
                'isbn.required' => 'ISBN wajib diisi!',
                'isbn.unique' => 'ISBN sudah terdaftar!',
                'jumlah_halaman.required' => 'Jumlah halaman wajib diisi!',
                'jumlah_halaman.min' => 'Jumlah halaman minimal 1!',
            ]
        );

        // Simpan ke tabel buku
        $buku = Buku::create([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'harga' => $validated['harga'],
            'tahun_terbit' => $validated['tahun_terbit'],
            'kategori_id' => $validated['kategori_id'],
        ]);

        // Simpan ke tabel detail_buku
        DetailBuku::create([
            'buku_id' => $buku->id,
            'isbn' => $validated['isbn'],
            'jumlah_halaman' => $validated['jumlah_halaman'],
        ]);

        return redirect()->route('buku')->with('success', 'Buku baru berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $detailBuku = Buku::with(['detail', 'kategori'])->findOrFail($id);
        return view('pages.buku.detail-buku', compact('detailBuku'));
    }

    public function edit(string $id)
    {
        $detailBuku = Buku::with('detail')->findOrFail($id);
        $kategoris = Kategori::all();
        return view('pages.buku.form-create', compact('detailBuku', 'kategoris'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate(
            [
                'judul' => 'required|min:5',
                'penulis' => 'required|min:5',
                'harga' => 'required|numeric',
                'tahun_terbit' => 'required|numeric',
                'kategori_id' => 'required|exists:kategori,id',
                'isbn' => 'required|string|unique:detail_buku,isbn,' . $id . ',buku_id',
                'jumlah_halaman' => 'required|integer|min:1',
            ],
            [
                'judul.required' => 'Judul buku wajib diisi!',
                'judul.min' => 'Judul minimal 5 karakter!',
                'penulis.required' => 'Penulis buku wajib diisi!',
                'penulis.min' => 'Penulis minimal 5 karakter!',
                'harga.required' => 'Harga wajib diisi!',
                'harga.numeric' => 'Harga harus berupa angka!',
                'tahun_terbit.required' => 'Tahun terbit wajib diisi!',
                'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka!',
                'kategori_id.required' => 'Kategori wajib dipilih!',
                'kategori_id.exists' => 'Kategori tidak valid!',
                'isbn.required' => 'ISBN wajib diisi!',
                'isbn.unique' => 'ISBN sudah terdaftar!',
                'jumlah_halaman.required' => 'Jumlah halaman wajib diisi!',
                'jumlah_halaman.min' => 'Jumlah halaman minimal 1!',
            ]
        );

        // Update tabel buku
        Buku::where('id', $id)->update([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'harga' => $validated['harga'],
            'tahun_terbit' => $validated['tahun_terbit'],
            'kategori_id' => $validated['kategori_id'],
        ]);

        // Update tabel detail_buku
        DetailBuku::where('buku_id', $id)->update([
            'isbn' => $validated['isbn'],
            'jumlah_halaman' => $validated['jumlah_halaman'],
        ]);

        return redirect()->route('buku')->with('success', 'Data buku berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $detailBuku = Buku::findOrFail($id);
        $detailBuku->delete();
        return redirect()->route('buku')->with('success', 'Data buku berhasil dihapus!');
    }
}