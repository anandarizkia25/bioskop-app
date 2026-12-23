# 🎬 CINETIX — Aplikasi Pemesanan Tiket Bioskop Online

**CINETIX** adalah aplikasi web pemesanan tiket bioskop berbasis **Laravel**, **Tailwind CSS**, dan **MySQL**. Pengguna dapat melihat daftar film yang sedang tayang maupun segera tayang, memilih jadwal studio, memilih kursi secara interaktif, dan melakukan pemesanan tiket. Sementara itu, Admin memiliki dashboard khusus untuk mengelola data film serta memantau rekap transaksi.

---

## ✨ Fitur Utama

### 👤 Pengguna (Customer)
* **Daftar Film:** Menampilkan film berstatus *Sedang Tayang* (`now_playing`) dan *Segera Tayang* (`coming_soon`) lengkap dengan poster, genre, durasi, dan rating usia.
* **Detail Film & Jadwal:** Melihat sinopsis lengkap serta pilihan jadwal tayang berdasarkan studio, tanggal, jam, dan harga tiket.
* **Pilih Kursi Interaktif:** Grid kursi bioskop (`A1`–`E8`) dengan indikator status kursi (*Tersedia*, *Dipilih*, dan *Terisi*) serta perhitungan total harga otomatis secara real-time.
* **Pembayaran (Simulasi):** Mendukung pilihan metode pembayaran simulasi (**QRIS**, **Transfer Bank**, dan **E-Wallet**).

### 🛠️ Admin
* **Dashboard Statistik:** Ringkasan total film, jumlah tiket terjual, dan total pendapatan.
* **CRUD Data Film:** Halaman terpisah untuk **Daftar Film** (`/admin`), **Tambah Film** (`/admin/movies/create`), **Edit Film** (`/admin/movies/{id}/edit`), dan **Hapus Film**.
* **Upload Poster:** Mendukung unggah gambar poster film langsung ke `storage/app/public/posters` (dengan placeholder otomatis jika tidak mengunggah gambar).
* **Rekap Transaksi:** Halaman khusus untuk memantau seluruh data pemesanan tiket pengguna.
* **Proteksi Akses:** Route admin dilindungi autentikasi serta pengecekan `role === 'admin'`.

---

## 🧰 Teknologi yang Digunakan

* **Backend:** Laravel 13 (PHP 8.3+)
* **Frontend:** Blade Template & Tailwind CSS (via CDN)
* **Database:** MySQL (`db_bioskop`)
* **Storage:** Laravel Public Disk (`php artisan storage:link`)

---

## 🚀 Cara Menjalankan di Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/anandarizkia25/bioskop-app.git](https://github.com/anandarizkia25/bioskop-app.git)
   cd bioskop-app
