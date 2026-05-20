<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class cobablade extends Controller
{
public function index()
{
    // 1. Membuat variabel di PHP
    $namaMahasiswa = "Naradita"; 
    $judulTugas = "Latihan Routing dan Blade";

    // 2. Mengirim variabel ke file blade bernama 'halo1' menggunakan fungsi compact()
    return view('cobacontroler', compact('namaMahasiswa', 'judulTugas'));
}
}
