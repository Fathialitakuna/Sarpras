<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\User;

class PageController extends Controller
{
    public function home()
    {

        $posts = Barang::all(); // ambil semua data dari tabel posts
        return view('home', compact('posts'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function barang() //return view untuk file yang mengandung data
    {
        $barang = Barang::all();
        return view('dashboard_folder.barang', compact('barang')); //view data barang
    }

    public function table_category() //mengarahkan data category ke view
    {
        $categories = Category::all();
        return view('dashboard_folder.table_category', compact('categories'));
    }

    public function user() 
    {
        $user = User::all();
        return view('dashboard_folder.table_user', compact('user'));
    }

    public function category() //mengarahkan data category ke view
    {
        $categories = Category::all();
        return view('dashboard_folder.category', compact('categories'));
    }

    public function peminjaman() 
    {
        $barangs = Barang::all();
        return view('dashboard_folder.peminjaman', compact('barangs'));
    }

    public function tablePeminjaman() 
    {
        $barangs = Peminjaman::all();
        return view('dashboard_folder.table_peminjaman', compact('barangs'));
    }

}
