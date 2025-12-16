<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama'  => 'required',
            'harga' => 'required|integer'
        ]);

        $produk = Produk::create([
            'nama'  => $request->nama,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $produk
        ], 201);
    }

    public function read()
    {
        return response()->json([
            'data' => Produk::all()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'nama'  => 'required',
            'harga' => 'required|integer'
        ]);

        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json(['message'=>'Produk tidak ditemukan'],404);
        }

        $produk->update([
            'nama'  => $request->nama,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data'    => $produk
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json(['message'=>'Produk tidak ditemukan'],404);
        }

        $produk->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
