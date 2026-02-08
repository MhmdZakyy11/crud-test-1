<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Kategori, Produk};

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::latest()->paginate(3);
        return view('produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategories = Kategori::all();
        return view('produk.create', compact('kategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $NamaGambar = null;
        if($request->hasFile('Gambar')){
            $gambar = $request->file('Gambar');
            $NamaGambar = time().'.'.$gambar->getClientOriginalExtension();
            $gambar->move(public_path('images'), $NamaGambar);
            $NamaGambar= 'uploads/produk/'.$NamaGambar;
        }

     $request->validate([
        'KodeProduk' => 'required|max:255',
        'NamaProduk' => 'required|max:255',
        'Deskripsi' => 'nullable',
        'HargaProduk' => 'required|numeric',
        'StokProduk' => 'required|numeric',
        'KategoriId' => 'required|exists:kategories,KategoriId',
        'Gambar' => 'nullable|image|max:2048',

        ]);
        
        Produk::create($request->all());
        
        return redirect()->route('produk.index')->with('success', 'Produk Berhasil Ditambahkan');
    }

    /**
     
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $produk = Produk::with('kategori')->findOrFail($produk->ProdukId);
        $kategories = Kategori::all();
        return view('produk.edit', compact('produk' , 'kategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk )
    {
        $produk = Produk::findOrFail($produk->ProdukId);
        $request->validate([
            'KodeProduk' => 'required|max:255',
            'NamaProduk' => 'required|max:255',
            'Deskripsi' => 'nullable',
            'HargaProduk' => 'required|numeric',
            'StokProduk' => 'required|numeric',
            'KategoriId' => 'required|exists:kategories,KategoriId',
            'Gambar' => 'nullable|image|max:2048',
    
            ]);
            $produk->update($request->all());
            return redirect()->route('produk.index')->with('success', 'Produk Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk Berhasil Dihapus');
    }
}
