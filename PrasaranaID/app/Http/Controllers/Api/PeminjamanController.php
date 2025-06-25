<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Barang;
class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $peminjaman = Peminjaman::join('barangs', 'barangs.id', '=', 'peminjaman.barang_id')
        ->select('peminjaman.*', 'barangs.name as barang')
        ->get();

        return response()->json([
            'data' => $peminjaman
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $peminjaman = Peminjaman::create([
            'code' => $request->code,
            'borrower_name' => $request->borrower_name,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'borrow_date' => $request->borrow_date,
            'lokasi' => $request->lokasi,
            'return_date' => $request->return_date,
         
        ]);
         return response()->json([
            'data' => $peminjaman
        ], 200);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
