<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        $kategori = Kategori::create([
            'nama' => $request->nama
        ]);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $kategori
        ], 201);
    }

    public function read()
    {
        return response()->json([
            'data' => Kategori::all()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'   => 'required',
            'nama' => 'required'
        ]);

        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json(['message'=>'Kategori tidak ditemukan'],404);
        }

        $kategori->update([
            'nama' => $request->nama
        ]);

        return response()->json([
            'message' => 'Kategori berhasil diupdate',
            'data'    => $kategori
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json(['message'=>'Kategori tidak ditemukan'],404);
        }

        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
