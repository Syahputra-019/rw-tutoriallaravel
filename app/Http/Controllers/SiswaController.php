<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(){
        // mengambil semua data siswa
        $siswa = Siswa::all();

        // mengirim data ke view
        return view('siswa.index', ['siswa' => $siswa]);
    }
}
