<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laundry;

class LaundryController extends Controller
{
    // READ: Menampilkan semua data
    public function index()
    {
        $data_laundry = Laundry::all();
        return view('laundry.index', compact('data_laundry'));
    }

    // CREATE: Menyimpan data baru
    public function store(Request $request)
    {
        Laundry::create($request->all());
        return redirect('/laundry')->with('sukses', 'Data Berhasil Ditambah');
    }

    // UPDATE: Mengubah data yang sudah ada
    public function update(Request $request, $id)
    {
        $laundry = Laundry::find($id);
        $laundry->update($request->all());
        return redirect('/laundry')->with('sukses', 'Data Berhasil Diupdate');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $laundry = Laundry::find($id);
        $laundry->delete();
        return redirect('/laundry')->with('sukses', 'Data Berhasil Dihapus');
    }
}