<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalKategori = Product::distinct('kategori')->count('kategori');
        $totalNilai = Product::sum('harga');
        $produkTerbaru = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalNilai',
            'produkTerbaru'
        ));
    }
}
