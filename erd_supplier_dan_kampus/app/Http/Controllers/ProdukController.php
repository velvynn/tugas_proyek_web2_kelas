<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Produk::with('supplier')->get();
        return view('produk.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('produk.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_produk' => 'required|string|max:100',
                'harga' => 'required|numeric|min:0',
                'supplier_id' => 'required|exists:suppliers,id'
            ]);

            Produk::create([
                'nama_produk' => $request->nama_produk,
                'harga' => $request->harga,
                'supplier_id' => $request->supplier_id
            ]);

            return redirect()->route('produk.index')
                ->with('success', 'Produk berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = Produk::with('supplier')->findOrFail($id);
            return view('produk.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('produk.index')
                ->with('error', 'Data produk tidak ditemukan!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data = Produk::findOrFail($id);
            $suppliers = Supplier::all();
            return view('produk.edit', compact('data', 'suppliers'));
        } catch (\Exception $e) {
            return redirect()->route('produk.index')
                ->with('error', 'Data produk tidak ditemukan!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $data = Produk::findOrFail($id);
            
            $request->validate([
                'nama_produk' => 'required|string|max:100',
                'harga' => 'required|numeric|min:0',
                'supplier_id' => 'required|exists:suppliers,id'
            ]);

            $data->update([
                'nama_produk' => $request->nama_produk,
                'harga' => $request->harga,
                'supplier_id' => $request->supplier_id
            ]);

            return redirect()->route('produk.index')
                ->with('success', 'Produk berhasil diupdate!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $data = Produk::findOrFail($id);
            $data->delete();
            return redirect()->route('produk.index')
                ->with('success', 'Produk berhasil dihapus!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }
}