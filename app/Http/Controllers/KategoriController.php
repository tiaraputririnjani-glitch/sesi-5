<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     * URL: localhost:8000/kategori
     */
    public function index()
    {
        return "Ini adalah Halaman Daftar Kategori (Index)";
    }

    /**
     * Show the form for creating a new resource.
     * URL: localhost:8000/kategori/create
     */
    public function create()
    {
        return "Ini adalah Halaman Form Tambah Kategori";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Digunakan nanti untuk proses simpan ke database
    }

    /**
     * Display the specified resource.
     * URL: localhost:8000/kategori/{id}
     */
    public function show(string $id)
    {
        return "Menampilkan detail Kategori dengan ID: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     * URL: localhost:8000/kategori/{id}/edit
     */
    public function edit(string $id)
    {
        return "Ini adalah Halaman Form Edit Kategori ID: " . $id;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Digunakan nanti untuk proses update database
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Digunakan nanti untuk proses hapus data
    }
}