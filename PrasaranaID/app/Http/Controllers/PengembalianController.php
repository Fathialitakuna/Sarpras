<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use App\Exports\PengembalianExport;
use Maatwebsite\Excel\Facades\Excel;

class PengembalianController extends Controller
{

    public function index()
    {
        $pengembalians = Pengembalian::with('peminjaman.barangs')->get();

        return view('dashboard_folder.table_pengembalian', compact('pengembalians'));
    }

    public function create()
    {
        $peminjamans = Peminjaman::all(); // Untuk ditampilkan di dropdown
        return view('dashboard_folder.pengembalian', compact('peminjamans'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal_pengembalian' => 'required|date',
            'kondisi' => 'required',
        ]);

        $newPengembalian = Pengembalian::create([
            'peminjaman_id' => $request->peminjaman_id,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'kondisi' => $request->kondisi,
        ]);

        $code = 'PB-' . $newPengembalian->id;

        $newPengembalian->update([
            'code' => $code
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Barang berhasil dikembalikan.');
    }

    public function approve($id) //logic untuk status
    {
        $pengembalians = Pengembalian::with('peminjaman.barangs')->findOrFail($id);
        $pengembalians->status = 'approved';
        $pengembalians->save();

        // $pengembalians->peminjaman->barangs->update(['stock' => $pengembalians->barangs->stock + $pengembalians->jumlah]);

        // Ambil barang dari relasi peminjaman
        $barang = $pengembalians->peminjaman->barangs;

        // Tambahkan stok barang sesuai jumlah yang dikembalikan
        $barang->stock += $pengembalians->peminjaman->jumlah;
        $barang->save(); // Simpan perubahan stok

        return redirect()->back()->with('success', 'Pengembalian disetujui.');
    }

    public function reject($id)
    {
        $pengembalians = Pengembalian::findOrFail($id);
        $pengembalians->status = 'rejected';
        $pengembalians->save();

        return redirect()->back()->with('error', 'Pengembalian ditolak.');
    }

    public function export() //export excel
    {
        return Excel::download(new PengembalianExport, 'pengembalian.xlsx');
    }
}
