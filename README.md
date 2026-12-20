# Web UMKM Minuman

Aplikasi web **MVP** untuk operasional UMKM minuman, dibangun dengan Laravel 13, Blade, dan Tailwind CSS. Aplikasi menggabungkan kasir POS, pengelolaan stok dan resep, pencatatan keuangan, pelanggan, serta program loyalitas.

Fokus proyek ini adalah satu kedai dalam satu instalasi. Fitur operasional utamanya tersedia, tetapi integrasi payment gateway belum disediakan. Gunakan sebagai MVP dan sesuaikan konfigurasi serta proses bisnis sebelum dipakai untuk operasional produksi.

## Fitur

### POS dan shift kasir
- Katalog produk, pencarian, varian gula/es/topping, catatan item, dan keranjang.
- Checkout tunai, QRIS, atau transfer serta kalkulasi kembalian untuk pembayaran tunai.
- Struk transaksi yang dapat dicetak.
- Buka/tutup shift, pencatatan kas keluar, dan ringkasan pembayaran per metode.

> QRIS dan transfer dicatat sebagai metode pembayaran. Aplikasi tidak terhubung ke payment gateway atau memverifikasi pembayaran secara otomatis; checkout saat ini mencatat transaksi sebagai lunas. Pastikan pembayaran nontunai sudah diterima sebelum menyelesaikan transaksi.

### Stok dan pengadaan (SCM)
- Kelola bahan baku, produk, resep, dan pemasok.
- Stok bahan berkurang otomatis berdasarkan resep saat transaksi dibuat.
- Restock menambah stok dan mencatat pengeluaran di arus kas.
- Riwayat mutasi stok serta peringatan stok menipis.

### Keuangan (ERP)
- Ringkasan omzet, arus kas, pengeluaran, estimasi laba, dan margin.
- Pencatatan biaya operasional, filter riwayat, ekspor CSV, dan tampilan cetak laporan.

### Pelanggan dan loyalitas (CRM)
- Data pelanggan, riwayat transaksi, poin/stamp, dan tingkatan member.
- Penyesuaian poin oleh owner dan tautan pesan WhatsApp.
- Portal pelanggan untuk klaim kode struk dan melihat kartu loyalitas.

### Akses pengguna
- Login untuk owner dan kasir dengan pembatasan akses berdasarkan peran.
- Pendaftaran publik dinonaktifkan. Buat akun pengelola melalui perintah `php artisan user:create`.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- SQLite untuk penggunaan lokal (MySQL juga dikonfigurasi untuk deployment Wasmer)

## Menjalankan secara lokal

```bash
git clone https://github.com/mrplague1244/Web-UMKM.git
cd Web-UMKM
composer install
cp .env.example .env
php artisan key:generate
```

Pastikan file database SQLite tersedia, lalu siapkan skema dan aset:

```bash
mkdir -p database
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Halaman kasir berada di `/seller/pos`; portal klaim pelanggan ada di `/customer/claim`.

Seeder menambahkan data contoh, termasuk akun demo. Kredensial demo menggunakan password `password` dan hanya ditujukan untuk lingkungan lokal. Jangan gunakan akun atau password demo di deployment publik; ubah/hapus akun tersebut sebelum membuka aplikasi ke pengguna.

Akun tambahan dapat dibuat dengan:

```bash
php artisan user:create
```

Ikuti prompt interaktif untuk membuat akun dan memilih peran.

## Konfigurasi kedai

Atur identitas kedai, aturan loyalitas, pilihan varian, dan teks WhatsApp di `config/beverage.php`. Setelah mengubah konfigurasi pada deployment dengan config cache, jalankan `php artisan config:clear` atau bangun ulang cache konfigurasi.

## Deployment

Repo ini menyertakan konfigurasi Wasmer Edge di `wasmer.toml`, `app.yaml`, `php.ini`, dan `bootstrap-edge.php`. `app.yaml` mengatur aplikasi production menggunakan MySQL. Sesuaikan URL aplikasi dan sediakan kredensial/variabel koneksi database yang diwajibkan environment deployment sebelum menjalankan migrasi.

Jangan mengaktifkan `APP_DEBUG` di production. Pastikan `APP_KEY` terisi, gunakan akun dengan password kuat, dan siapkan backup database sebelum menerima data transaksi nyata.

## Pengujian

Jalankan test suite Laravel dengan:

```bash
php artisan test
```

README ini tidak mencantumkan angka hasil test statis; jumlah test dapat berubah seiring perkembangan kode.

## Lisensi

Didistribusikan di bawah lisensi MIT. Lihat [LICENSE](LICENSE).
