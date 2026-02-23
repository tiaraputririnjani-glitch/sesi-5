<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InfoController extends Controller
{
    public function halo()
    {
        return "Halo! Ini adalah respon dari InfoController.";
    }

    public function kampus()
    {
        return "Saya kuliah di STMIK IKMI Cirebon";
    }

    public function dosen(): View
    {
        $namaDosen = "Rudi Kurniawan, S.Kom., M.T.";
        $matkul = "Pemrograman Web Lanjut";
        $mahasiswa = ["dea", "aul", "putri", "ara", "dirga", "tiara"]; 
        $tahun = "2025/2026";

        return view('info_dosen', [
            'nama' => $namaDosen, 
            'mata_kuliah' => $matkul, 
            'list_mhs' => $mahasiswa,
            'thn_akademik' => $tahun 
        ]);
    }
    // Tambahkan di dalam class InfoController
public function detailMahasiswa($nama, $nim): View
{
    // Parameter $nama dan $nim diambil dari URL [cite: 159]
    return view('detail_mahasiswa', [
        'nama_mhs' => $nama,
        'nim_mhs' => $nim
    ]);
}
}