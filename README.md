# 🍃 EcoDrop - Bank Sampah Digital

**EcoDrop** adalah platform berbasis web yang dirancang untuk mendigitalisasi manajemen operasional Bank Sampah. Aplikasi ini bertujuan membantu masyarakat (nasabah) mengonversi sampah kering bernilai ekonomi menjadi saldo rupiah digital secara transparan, sekaligus mempermudah pengelola (admin) dalam memvalidasi timbangan dan mengatur arus kas pencairan dana.

---

## 📌 Alur Kerja Sistem (Workflow)

Aplikasi EcoDrop mengintegrasikan dua peran utama (Warga & Admin) dalam satu ekosistem linier:
1. **Registrasi Akun Baru:** Warga mendaftarkan diri secara mandiri melalui sistem login.
2. **Pengajuan Setoran:** Warga memilih kategori sampah (misal: Plastik, Kertas, Logam) dan memasukkan berat estimasi (Kg) melalui form setoran.
3. **Auto-Profil Nasabah:** Jika pengguna baru pertama kali menyetor, sistem otomatis membuatkan profil dompet digital di latar belakang agar kebal dari eror database kosong.
4. **Validasi Admin:** Transaksi masuk ke antrean admin dengan status `Pending`. Admin memeriksa kesesuaian fisik sampah dan timbangan di lapangan.
5. **Pencatatan Finansial:** * Jika **Disetujui**: Status berubah, dan saldo warga otomatis bertambah otomatis dihitung dari `berat * harga per Kg`.
   * Jika **Ditolak**: Status berubah, dan tidak ada penambahan saldo.
6. **Pencairan Dana (Withdrawal):** Warga dapat mencairkan akumulasi saldonya kapan saja dengan 3 pilihan fleksibel: **QRIS**, **Transfer Bank**, atau **Uang Tunai (Cash)**.

---

## 👥 Hak Akses & Cakupan Fitur

### 1. Panel Warga / Nasabah (Customer Side)
* **Informasi Saldo Terpusat:** Menampilkan sisa saldo tabungan digital warga secara *real-time* pada halaman dashboard utama.
* **Sistem Setor Sampah Kering:** Form pengajuan tabungan sampah kering yang mudah dipahami lengkap dengan integrasi harga per kategori.
* **Modul Tarik Saldo Multipembayaran:** Menyediakan opsi penarikan saldo menggunakan metode QRIS, Transfer Bank, atau Cash (Uang Tunai) di Drop Point terdekat.

### 2. Panel Pengelola (Admin Side)
* **Metrik Statistik Bank Sampah:** Menampilkan rangkuman total warga yang bergabung, jumlah berkas antrean yang harus divalidasi, dan jumlah kategori sampah aktif.
* **Manajemen Master Kategori:** Otoritas penuh untuk menambah, mengubah harga per kilogram, atau menghapus komoditas sampah mengikuti fluktuasi pasar.
* **Validasi & Eksekusi Antrean:** Konsol kendali untuk menyetujui/menolak pengajuan setoran serta memantau log riwayat transaksi.
* **Fungsi Hapus & Reset Sistem:** * **Hapus Antrean:** Menghapus rekaman log tertentu yang salah input.
   * **Reset ID TRX:** Mengosongkan seluruh tabel transaksi dan mengembalikan penomoran ID urutan kembali ke angka 1 untuk siklus pembukuan baru.
