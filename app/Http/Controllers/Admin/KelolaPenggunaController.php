<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KelolaPenggunaController extends Controller
{

    // ======================
    // TAMPILKAN HALAMAN
    // ======================
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.kelola-pengguna', compact('users'));
    }

    // ======================
    // SIMPAN DATA
    // ======================
    public function store(Request $request)
    {

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'role'=>'required'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>$request->role
        ]);

        return redirect()->route('kelola-pengguna')
            ->with('success','User berhasil ditambahkan');
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request,$id)
    {
        $user=User::findOrFail($id);

        $user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'role'=>$request->role
        ]);

        return back()->with('success','User berhasil diupdate');
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success','User berhasil dihapus');
    }

}
