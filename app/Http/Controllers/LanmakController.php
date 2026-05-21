<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class LanmakController extends Controller
{
    // 1. Menampilkan Halaman Utama
    public function index()
    {
        return view('lanmak');
    }

    // 2. Mengirim Data Grafik Buatan (Tanpa Database)
    public function getSales()
    {
        // Kita buat data tiruan langsung di sini
        $sales = [
            ["tahun" => 2017, "total_penjualan" => 150],
            ["tahun" => 2018, "total_penjualan" => 120],
            ["tahun" => 2019, "total_penjualan" => 200],
            ["tahun" => 2020, "total_penjualan" => 300],
            ["tahun" => 2021, "total_penjualan" => 350],
            ["tahun" => 2022, "total_penjualan" => 500],
            ["tahun" => 2023, "total_penjualan" => 800],
            ["tahun" => 2024, "total_penjualan" => 900],
            ["tahun" => 2025, "total_penjualan" => 700],
            ["tahun" => 2026, "total_penjualan" => 200],
        ];

        // Mengembalikan data dalam bentuk JSON agar bisa dibaca oleh Chart.js
        return response()->json($sales);
    }

    // 3. Menangkap Pesan Sementara (Tanpa Disimpan ke Database)
    public function storeMessage(Request $request)
    {
        // Cukup mengembalikan tulisan "success" agar efek AJAX di browser-mu tetap bekerja
        return "success";
    }

    public function about()
    {
        return view("about");
    }

    public function service()
    {
        return view("service");
    }

    public function contact()
    {
        return view("contact");
    }

       public function proses_pembuatan_patung()
    {
        return view("proses_pembuatan_patung");
    }

}