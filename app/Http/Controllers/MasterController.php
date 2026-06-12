<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    // Menampilkan halaman Master Buku
    public function buku()
    {
        // Tetap seperti kodemu yang lama agar tidak error saat diakses
        $books = DB::table('books')->get();
        return view('master.buku', compact('books'));
    }

    // Menampilkan halaman Master Kategori
    public function kategori()
    {
        // PERBAIKAN: Mengambil data langsung dari tabel 'categories' yang benar
        $categories = DB::table('categories')->get();

        return view('master.kategori', compact('categories'));
    }
}