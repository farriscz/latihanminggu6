<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Array minimal 3 nama mahasiswa
        $mahasiswa = ['Sendy Prayogo', 'Radot', 'Budi Santoso', 'Memol Sumalsemol'];

        return view('pages.mahasiswa', [
            'mahasiswa' => $mahasiswa
        ]);
    }
}