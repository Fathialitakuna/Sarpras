<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function index()
    {
        //
        $pengembalian = Pengembalian::join('peminjaman', 'peminjaman.id', '=', 'pengembalians.peminjaman_id')
        ->select('pengembalians.*', 'peminjaman.code as code_peminjam', 
        'peminjaman.borrower_name as peminjam')
        ->get();

        return response()->json([
            'data' => $pengembalian
        ], 200);
    }

    public function create()
    {
        //
    }

        public function store(Request $request)
    {
        //
        $pengembalian = Pengembalian::create([
            'code' => $request->code,
            'peminjaman_id' => $request->peminjaman_id,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'kondisi' => $request->kondisi,
        ]);
         return response()->json([
            'data' => $pengembalian
        ], 200);
    }


}
