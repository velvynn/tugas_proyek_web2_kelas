<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Supplier::all();
        return view('supplier.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_supplier' => 'required|string|max:100|unique:suppliers,nama_supplier',
                'alamat' => 'required|string|max:255'
            ]);

            Supplier::create([
                'nama_supplier' => $request->nama_supplier,
                'alamat' => $request->alamat
            ]);

            return redirect()->route('supplier.index')
                ->with('success', 'Supplier berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan supplier: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $data = Supplier::with('produks')->findOrFail($id);
            return view('supplier.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('supplier.index')
                ->with('error', 'Data supplier tidak ditemukan!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data = Supplier::findOrFail($id);
            return view('supplier.edit', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('supplier.index')
                ->with('error', 'Data supplier tidak ditemukan!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $data = Supplier::findOrFail($id);
            
            $request->validate([
                'nama_supplier' => 'required|string|max:100|unique:suppliers,nama_supplier,' . $id,
                'alamat' => 'required|string|max:255'
            ]);

            $data->update([
                'nama_supplier' => $request->nama_supplier,
                'alamat' => $request->alamat
            ]);

            return redirect()->route('supplier.index')
                ->with('success', 'Supplier berhasil diupdate!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate supplier: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $data = Supplier::findOrFail($id);
            
            // Cek apakah supplier memiliki produk
            if ($data->produks()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Supplier tidak bisa dihapus karena masih memiliki ' . $data->produks()->count() . ' produk!');
            }
            
            $data->delete();
            return redirect()->route('supplier.index')
                ->with('success', 'Supplier berhasil dihapus!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus supplier: ' . $e->getMessage());
        }
    }
}