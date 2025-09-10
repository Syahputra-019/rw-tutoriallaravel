<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    public function index()
    {
        // mengambil semua data karyawan
        $karyawan = Karyawan::all();

        // mengirim data karyawan ke view
        return view('karyawan.index', ['karyawan' => $karyawan]);
    }

    public function tambah()
    {
        // memanggil view tambah
        return view('karyawan.tambah');
    }

    // controller kayawan store
    public function store(Request $request)
    {
        // insert data ke tabel karyawan menggunkan eloquent
        Karyawan::create([
            'karyawan_nama' => $request->nama,
            'karyawan_jabatan' => $request->jabatan,
            'karyawan_umur' => $request->umur,
            'karyawan_alamat' => $request->alamat,
        ]);

        // alihkan halaman ke halaman karyawan
        return redirect('/karyawan');
    }

    // metod untuk edit data database ke table karyawan
    public function edit($id)
    {
        // ambil data karyawan berdasarkan id menggunkan eloquent
        $karyawan = Karyawan::find($id);

        // tampilkan view edit dan kirim data karyawan return
        return view('karyawan.edit', ['karyawan' => $karyawan]);
    }

    // membuat method update
    public function update(Request $request, $id)
    {
        // validasi data
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'umur' => 'required|integer|min:18',
            'alamat' => 'required|string',
        ]);

        // cari data berdasarkan id
        $karyawan = Karyawan::findOrFail($id);

        // update data karyawan di database
        $karyawan->update([
            'karyawan_nama' => $request->nama,
            'karyawan_jabatan' => $request->jabatan,
            'karyawan_umur' => $request->umur,
            'karyawan_alamat' => $request->alamat,
        ]);

        // setelah itu redirect kembali ke halaman utama data karyawan
        return redirect('/karyawan')->with('success', 'selamat data karyawan anda berhasil di update');
    }

    // method untuk menghapus data dari table karyawan
    public function hapus($id)
    {
        $karyawan = Karyawan::find($id);

        // alihkan halaman ke karyawan
        $karyawan->delete();
        return redirect('/karyawan');
    }
}
