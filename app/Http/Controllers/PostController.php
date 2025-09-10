<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // public function index()
    // {
    //     // ambil data post dengan pagination
    //     $beritas = Berita::paginate(5);

    //     // mengembalikan view dan mengirim data posts
    //     return view('berita.index', compact('beritas'));
    // }

    // fitur pencarian
    public function index(Request $request)
    {
        // ambil data keyword dari request untuk fitur search
        $search = $request->input('search');

        // query berdasarkan keyword atay tampilan semua jika tidak ada pencarian
        $beritas = Berita::when($search, function ($query, $search)
        {
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orwhere('isi', 'like', '%' . $search . '%');
        })->paginate(5);

        // mengembalikan view dan mengirim data posts dan keyword pencarian
        return view('berita.index', compact('beritas', 'search'));
    }
}
