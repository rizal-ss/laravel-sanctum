<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email'
        ]);

        $pelanggan = Pelanggan::create([
            'nama'  => $request->nama,
            'email' => $request->email
        ]);

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan',
            'data'    => $pelanggan
        ], 201);
    }

    public function read()
    {
        return response()->json([
            'data' => Pelanggan::all()
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'nama'  => 'required',
            'email' => 'required|email'
        ]);

        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json(['message'=>'Pelanggan tidak ditemukan'],404);
        }

        $pelanggan->update([
            'nama'  => $request->nama,
            'email' => $request->email
        ]);

        return response()->json([
            'message' => 'Pelanggan berhasil diupdate',
            'data'    => $pelanggan
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json(['message'=>'Pelanggan tidak ditemukan'],404);
        }

        $pelanggan->delete();

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ]);
    }
}
