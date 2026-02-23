# 📚 Quiz Evaluasi: Controller & Routing (Modul 5)
**Mata Kuliah:** Pemrograman Web Lanjut (Laravel 12)  
**Nama:** Tiara Putri Rinjani  
**NIM:** 43240443  
**Kampus:** STMIK IKMI Cirebon

---

## 🛠️ Tugas yang Dikerjakan
Laporan penyelesaian kuis praktikum mandiri dengan rincian fitur sebagai berikut:
* **Resource Controller:** Membuat `BukuController` untuk manajemen data koleksi perpustakaan.
* **Resource Routing:** Mendaftarkan rute tunggal `/koleksi` yang mencakup 7 method standar CRUD.
* **Data Binding:** Mengirimkan data array judul buku dari Controller ke View menggunakan Laravel Blade.
* **Dynamic URL:** Mengimplementasikan parameter ID pada method `show` untuk detail buku dinamis.
* **Bonus Point:** Menerapkan Type-Hinting `: View` sesuai standar Laravel 12.

---

## 🚀 Cara Menjalankan Proyek
1. **Halaman Daftar Buku:** `http://localhost:8000/koleksi`
2. **Halaman Detail Buku:** `http://localhost:8000/koleksi/{id}`
3. **Cek Rute:** `php artisan route:list --path=koleksi`