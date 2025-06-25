<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = 'user';
        $user->password = Hash::make($request->password);
        $user->save();

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('table_user');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function create()
{
    return view('dashboard_folder.register'); // pastikan ada file `register.blade.php` di folder resources/views/
}


    public function user() 
    {
        $user = User::all();
        return view('dashboard_folder.table_user', compact('user'));
    }

    public function edit($id){
        $user = User::find($id);
        return view('dashboard_folder.edit_user', compact('user'));
    }

    public function update (Request $request, $id){
        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save(); //menyimpan data ulang
        return redirect('/table_user');
    }

    public function delete($id){
        $user = User::find($id);
        $user->delete(); 
        return redirect('/table_user');
    }



}


