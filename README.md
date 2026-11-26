# Sistem Kasir & Manajemen Bengkel Motor

Sistem Informasi Kasir dan Manajemen Bengkel berbasis web yang dikembangkan menggunakan framework **Laravel**. Sistem ini dirancang khusus untuk menangani alur bisnis bengkel motor, mulai dari manajemen stok *sparepart*, layanan servis, transaksi kasir (penjualan & pembelian), hingga perhitungan komisi dan penggajian mekanik secara otomatis.

## 🚀 Fitur Utama

Sistem ini dilengkapi dengan berbagai fitur yang disesuaikan dengan kebutuhan operasional bengkel:
- **Manajemen Barang & Servis:** Pencatatan stok barang (sparepart/oli) dengan batas minimum, dan pendaftaran jenis layanan servis.
- **Kasir Penjualan (Point of Sale):** Fitur kasir yang dilengkapi dengan dukungan **Scanner Barcode** (alat fisik maupun kamera HP) untuk mempercepat transaksi.
- **Kasir Pembelian (Restock):** Pencatatan belanja barang dari *supplier* yang terintegrasi langsung dengan penambahan stok otomatis.
- **Penggajian Mekanik:** Sistem mutakhir untuk menghitung gaji mekanik berdasarkan dua tipe: **Gaji Bulanan** (Evaluasi KPI) dan **Komisi Persenan/Nominal** (Bisa dicairkan dengan riwayat yang rapi).
- **Integrasi WhatsApp:** Pengiriman struk rincian komisi langsung ke nomor WhatsApp mekanik.
- **Manajemen Pengguna (Role Base):** Pembatasan hak akses antara **Admin** (Akses Penuh) dan **Kasir** (Akses Terbatas).

## 💻 Kebutuhan Sistem
- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Ekstensi PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## 🛠️ Panduan Instalasi (Localhost)

Jika Anda ingin menjalankan ulang proyek ini di komputer lokal (localhost), ikuti langkah-langkah berikut:

1. Ekstrak atau *Clone* *repository* proyek ini.
2. Buka terminal pada direktori proyek dan jalankan perintah:
   ```bash
   composer install