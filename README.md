# 🍃 EcoDrop - Bank Sampah Digital

**EcoDrop** adalah aplikasi berbasis web yang dirancang untuk mengelola sistem operasional Bank Sampah secara digital. Aplikasi ini mendigitalisasi proses penyetoran sampah kering dari warga (nasabah) dan mengonversinya menjadi saldo digital rupiah yang dapat dicairkan melalui berbagai metode pembayaran.

---

## 🚀 Fitur Utama

### 👤 Fitur Customer / Warga (Nasabah)
* **Dashboard Saldo:** Menampilkan akumulasi total saldo tabungan rupiah secara *real-time*.
* **Ajukan Setor Sampah:** Form input setoran sampah kering berdasarkan kategori komoditas dan berat bersih tumpukan (Kg).
* **Auto-Create Profil:** Sistem otomatis membuat profil entitas nasabah baru di latar belakang saat setoran pertama dikirim.
* **Pencairan Saldo:** Fitur penarikan dana dengan 3 opsi fleksibel: **QRIS**, **Transfer Bank**, dan **Tarik Tunai (Cash)** di Drop Point.

### ⚙️ Fitur Admin (Pengelola)
* **Dashboard Statistik:** Menampilkan rangkuman total warga aktif, jumlah antrean masuk, dan variasi kategori sampah.
* **Kelola Kategori Sampah:** Manajemen data master jenis sampah beserta penentuan harga beli per kilogramnya.
* **Validasi Setoran Sampah:** Panel verifikasi untuk menyetujui atau menolak berkas klaim timbangan sampah dari warga.
* **Sistem Log Keamanan:** Otomatisasi penambahan saldo dompet warga secara instan begitu status setoran diubah menjadi *Disetujui*.
* **Reset ID TRX:** Fitur satu tombol untuk mengosongkan riwayat antrean dan mengembalikan nomor urut ID Transaksi kembali ke angka 1.

---

## 🛠️ Tech Stack & Spesifikasi

* **Framework:** Laravel 12.61.1
* **Bahasa Pemrograman:** PHP 8.2.12
* **Database:** MySQL / MariaDB
* **CSS Framework:** Tailwind CSS (Laravel Breeze Layout)
* **Server Lokal:** PHP Artisan Development Server

---

## 📦 Langkah Instalasi Proyek

Jika ingin menjalankan proyek ini di perangkat baru, ikuti instruksi berikut:

1. **Clone & Masuk ke Direktori Proyek**
   ```bash
   cd ecodrop
