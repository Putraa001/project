<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Pastikan ini ada
use Illuminate\Support\Str; // Pastikan ini ada jika Anda menggunakan Str::limit()

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan beberapa produk.
     */
    public function index()
    {
        // Ambil 3 produk terbaru dari database
        
        $latestProducts = Product::orderBy('created_at', 'desc')->take(3)->get();

        // Kembalikan view dashboard dan teruskan data produk
        return view('dashboard', compact('latestProducts'));
    }
}