<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;

class PeminjamanController extends Controller
{
    public function tablePeminjaman()
    {
        $peminjamans = Peminjaman::with('barangs')->get();
        return view('dashboard_folder.table_peminjaman', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::all();

        return view('dashboard_folder.peminjaman', compact('barangs'));
    }

    public function store(Request $request)
    {
        // logika store peminjaman
        $request->validate(
            [ //cek kolom valid atau tidak
                'borrower_name' => 'required|string|max:255',
                'barang_id' => 'required|exists:barangs,id',
                'jumlah' => 'required|integer|min:1',
                'lokasi' => 'required|string|max:255',
                'borrow_date' => 'required|date',
                'return_date' => 'nullable|date|after_or_equal:borrow_date',
            ],
            [
                'name.required' => 'Nama Harus Diisi' //pesan error
            ]
        );

        $newPeminjaman = Peminjaman::create([ //create category
            'borrower_name' => $request->borrower_name,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'lokasi' => $request->lokasi,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
        ]);

        $code = 'PJ-' . $newPeminjaman->id;

        $newPeminjaman->update([
            'code' => $code
        ]);

        return redirect()->route('peminjaman.table_peminjaman');
    }

    // public function edit($id)
    // {
    //     $peminjaman = Peminjaman::findOrFail($id);
    //     $barangs = Barang::all(); // untuk dropdown pilihan barang
    //     return view('dashboard_folder.edit_peminjaman', compact('peminjaman', 'barangs'));
    // }

    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'borrower_name' => 'required|string|max:255',
    //         'barang_id' => 'required|exists:barangs,id',
    //         'jumlah' => 'required|integer|min:1',
    //         'lokasi' => 'required|string|max:255',
    //         'borrow_date' => 'required|date',
    //         'return_date' => 'nullable|date|after_or_equal:borrow_date',
    //     ]);

    //     $peminjaman = Peminjaman::findOrFail($id);
    //     $peminjaman->update([
    //         'borrower_name' => $request->borrower_name,
    //         'barang_id' => $request->barang_id,
    //         'jumlah' => $request->jumlah,
    //         'lokasi' => $request->lokasi,
    //         'borrow_date' => $request->borrow_date,
    //         'return_date' => $request->return_date,
    //     ]);

    //     return redirect()->route('peminjaman.table_peminjaman')->with('success', 'Peminjaman berhasil diperbarui.');
    // } table


    public function approve($id) //logic untuk status
    {
        $peminjaman = Peminjaman::with('barangs')->findOrFail($id);
        $peminjaman->status = 'approve';
        $peminjaman->save();

        $peminjaman->barangs->update(['stock' => $peminjaman->barangs->stock - $peminjaman->jumlah]);

        return redirect()->back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'reject';
        $peminjaman->save();

        return redirect()->back()->with('error', 'Peminjaman ditolak.');
    }

    public function export() //export excel
    {
        return Excel::download(new PeminjamanExport, 'peminjaman.xlsx');
    }
}
