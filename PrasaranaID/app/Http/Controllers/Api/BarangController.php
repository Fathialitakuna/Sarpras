<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Category;

class BarangController extends Controller
{
    public function index(){
        // $barangs = Barang::all();
        $barangs = Barang::join('categories', 'categories.id'  ,'=', 'barangs.category_id')
        ->select('barangs.*', 'categories.name as kategori')
        ->get();
        //join antara 2 table dengan tujuan agar terlihat name dari kategori barang bukan ID atau angka
        return response()->json([
            'data' => $barangs
        ], 200);
    }
}
