<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    public function index()
    {
        // mengampil semua data pegawai
        $pegawai = DB::table('pegawai')->get();

        // mengirim data ke view
        return view('pegawai.index', ['pegawai' => $pegawai]);
    }

    // method untuk menampilkan view form tambah pegawai
    public function tambah()
    {
        // memanggil view tambah
        return view('pegawai.tambah');
    }

    // method untuk insert data ke tabel pegawai
    public function store(Request $request)
    {
        // insert data ke tabel pegawai
        DB::table('pegawai')->insert([
            'pegawai_nama' => $request->nama,
            'pegawai_jabatan' => $request->jabatan,
            'pegawai_umur' => $request->umur,
            'pegawai_alamat' => $request->alamat
        ]);
        // alihkan halaman ke halaman pegawai
        return redirect('/pegawai');
    }

    // method untuk edit data database ke table pegawai
    public function edit($id)
    {
        // digunakan u, ambil data pegawai berdasarkan id
        $pegawai = DB::table('pegawai')->where('pegawai_id', $id)->first();

        // digunakan u, tampilkan view edit dan kirim data pegawai
        return view('pegawai.edit', ['pegawai' => $pegawai]);
    }

    // membuat method proses edit data
    public function update(Request $request, $id)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'umur' => 'required|integer|min:18',
            'alamat' => 'required|string',
        ]);

        // update data pegawai di database
        DB::table('pegawai')->where('pegawai_id', $id)->update([
            'pegawai_nama' => $request->nama,
            'pegawai_jabatan' =>$request->jabatan,
            'pegawai_umur' => $request->umur,
            'pegawai_alamat' => $request->alamat,
        ]);

        // setelah itu redirect kembali ke halaman utama data pegawai
        return redirect('/pegawai')->with('success', 'Selamat Data Pegawau Anda Berhasil diupdate');
    }

    // membuat method hapus pegawai
    public function hapus($id)
    {
        // hapus data pegawai berdasarkan id
        DB::table('pegawai')->where('pegawai_id', $id)->delete();

        // alihkan kembali ke halaman utama
        return redirect('/pegawai')->with('success', 'data pegawai berhasil di hapus');
    }
}
