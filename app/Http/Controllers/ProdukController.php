<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        return "Halaman Daftar Produk (Read All)";
    }

    // Menampilkan form tambah (Tugas Eksperimen 5d)
    public function create()
    {
        return "Halaman Form Tambah Produk";
    }

    public function store(Request $request)
    {
        //
    }

    // Menampilkan detail produk berdasarkan ID
    public function show(string $id)
    {
        return "Menampilkan detail produk dengan ID: " . $id;
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        return "Halaman Form Edit untuk Produk ID: " . $id;
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}