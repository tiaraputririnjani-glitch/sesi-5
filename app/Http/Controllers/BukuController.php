<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View; 
class BukuController extends Controller
{
    
    public function index(): View
    {
        
        $data_buku = [
            "Mastering Laravel 12 for Beginners", 
            "Membangun Database Modern dengan MySQL", 
            "Logika Algoritma Dasar & Struktur Data",
            "Keamanan Jaringan di Era Digital"
        ];

        
        return view('perpus_index', [
            'buku' => $data_buku
        ]);
    }


    public function show(string $id)
    {
        // Mengembalikan teks sesuai instruksi kuis [cite: 268]
        return "Anda sedang melihat detail buku dengan Kode: " . $id;
    }

    /**
     * Method standar resource lainnya dibiarkan kosong sesuai instruksi [cite: 213, 238]
     */
    public function create() { }
    public function store(Request $request) { }
    public function edit(string $id) { }
    public function update(Request $request, string $id) { }
    public function destroy(string $id) { }
}