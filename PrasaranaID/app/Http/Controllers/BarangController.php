<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;

class BarangController extends Controller
{

    public function index()
    {
        $barang = Barang::all();
        return view('dashboard_folder.barang', compact('barang')); //view data barang
    }

    public function create()
    {

        $categories = Category::get();

        return view('dashboard_folder.upload', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required',
            'stock' => 'required|int',
            'kondisi' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = time() . '.' . $request->image->extension(); //input image
        $request->image->move(public_path('images'), $imageName);
        $barangs = new Barang();
        $barangs->name = $request->name;
        $barangs->image = 'images/' . $imageName;
        $barangs->category_id = $request->category_id; // minta categry
        $barangs->stock = $request->stock;             // minta stock
        $barangs->kondisi = $request->kondisi;
        $barangs->save(); //menyimpan data ulang

        return redirect('barang');
    }

    public function edit($id) //agar bisa menampilkan fitur edit barang di table barang
    {
        $categories = Category::all(); //mengambil semua dta dari category
        $barang = Barang::find($id);
        return view('dashboard_folder.edit_barang', compact('barang', 'categories')); //menampilkan category yang sudah menyangkut ke id barang yang dipilih
    }

    public function update(Request $request, $id)
    {
        $barangs = Barang::find($id);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->file('image')->extension(); // gunakan file()
            $request->file('image')->move(public_path('images'), $imageName);
            $barangs->image = 'images/' . $imageName;
        }

        $barangs->name = $request->name;
        $barangs->category_id = $request->category_id;
        $barangs->stock = $request->stock;
        $barangs->kondisi = $request->kondisi;
        $barangs->save();

        return redirect('/barang');
    }

    public function delete($id)
    {
        $barang = Barang::find($id);
        $barang->delete();
        return redirect('/barang');
    }

    public function tambahStok(Request $request, $id) //tambah stock otomatis
    {
        $request->validate([
            'tambah_stock' => 'required|integer|not_in:0'
        ]);

        $barang = Barang::findOrFail($id);
        $newStock = $barang->stock + $request->tambah_stock;

        if ($newStock < 0) {
            return redirect()->back()->with('error', 'Stock tidak boleh kurang dari 0');
        }

        $barang->stock = $newStock;
        $barang->save();

        return redirect()->back()->with('success', 'Stock berhasil diperbarui!');
    }
}
