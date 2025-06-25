<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function create() {
        return view('dashboard_folder.category'); //mengarahkan ke file yg dituju
    }

    public function store(Request $request) { //mengisi kolom.

        $request->validate([ //cek kolom valid atau tidak
            'name' => 'required|string|max:255',
        ], 
    [
        'name.required' => 'Nama Harus Diisi' //pesan error
    ]
    );

        Category::create([ //create category
            'name' => $request->name,
        ]);

        //query builde
        // $categories = DB::table('categories')->create([

        // ])

        return redirect('/table_category'); //mengarahkan URL
    }

    public function index() //mengarahkan data category ke view
    {
        $categories = Category::all();
        return view('dashboard_folder.table_category', compact('categories'));
    }

    public function edit($id){
        $categories = Category::find($id);
        return view('dashboard_folder.edit_category', compact('categories')); //logic untuk mengarahkan id yang mau di edit
    }

    public function update (Request $request, $id){
        $categories = Category::find($id);
        $categories->name = $request->name; //minta nama
        $categories->save(); //menyimpan data ulang
        return redirect('/table_category');
    }

    public function delete($id){
        $categories = Category::find($id);
        $categories->delete(); 
        return redirect('/table_category');
    }

    
}
