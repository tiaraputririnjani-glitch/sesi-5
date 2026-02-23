# 📚 Quiz Evaluasi: Controller & Routing (Modul 5)
**Mata Kuliah:** Pemrograman Web Lanjut (Laravel 12)
**Nama:** Tiara Putri Rinjani
**NIM:** 43240443
[cite_start]**Kampus:** STMIK IKMI Cirebon [cite: 279, 280, 281, 282]

---

## 🛠️ Tugas yang Dikerjakan
[cite_start]Penyelesaian kuis praktikum mandiri dengan rincian sebagai berikut[cite: 285]:
* [cite_start]**Resource Controller:** Membuat `BukuController` untuk manajemen koleksi perpustakaan[cite: 286].
* [cite_start]**Resource Routing:** Mendaftarkan rute tunggal `/koleksi` yang mencakup 7 method standar CRUD[cite: 287].
* [cite_start]**Data Binding:** Mengirim data array judul buku dari Controller ke View menggunakan Laravel Blade[cite: 288].
* [cite_start]**Dynamic URL:** Mengimplementasikan parameter ID pada method `show` untuk menampilkan detail buku secara dinamis[cite: 289].
* [cite_start]**Bonus Point:** Menggunakan Type-Hinting `: View` pada method Controller (Standar Laravel 12).

---

## [cite_start]🚀 Cara Menjalankan Proyek [cite: 291]
1. **Halaman Daftar Buku:**
   [cite_start]Akses URL: `http://localhost:8000/koleksi` [cite: 294]
   [cite_start]*Output: Menampilkan list judul buku menggunakan @foreach*[cite: 295].

2. **Halaman Detail Buku:**
   [cite_start]Akses URL: `http://localhost:8000/koleksi/{id}` (Contoh: `/koleksi/101`) [cite: 297, 298]
   [cite_start]*Output: Menampilkan teks detail buku sesuai ID yang dimasukkan*[cite: 299].

3. [cite_start]**Cek List Rute:** [cite: 300]
   Jalankan perintah berikut di terminal:
   ```bash
   php artisan route:list --path=koleksi
   [cite_start]``` [cite: 301, 303]