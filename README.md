
# Aplikasi Billing Sederhana PHP

Aplikasi billing berbasis web yang dibangun dengan PHP native menggunakan arsitektur MVC.
<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/f2036929-03b5-4479-9c07-22ad7e115e41" />


Berdasarkan fitur yang ada, berikut adalah alur aplikasi:
- **Registrasi & Login:** 
    1. Pengguna baru pertama-tama harus mendaftar untuk membuat akun pribadi.
    2. Setelah berhasil login, pengguna akan disambut oleh halaman Dashboard.
    3. Langkah pertama yang ideal adalah mengisi data-data utama. Pengguna masuk ke menu Pelanggan untuk menambahkan semua kliennya, lalu ke menu Produk untuk menambahkan semua barang atau jasa yang ditawarkan.
- **Proses Transaksi:** 
    1. Ketika terjadi penjualan, pengguna masuk ke menu Invoice dan klik "Buat Invoice Baru".
    2. Di dalam form, pengguna memilih pelanggan dan produk dari daftar yang sudah ada, lalu memasukkan kuantitasnya. Sistem akan menghitung total secara otomatis.
    3. Invoice disimpan dengan status awal "Belum Lunas".

- **Manajemen Pembayaran:** 
    1. Ketika pelanggan sudah membayar, pengguna dapat melihat detail invoice tersebut dan mengubah statusnya menjadi "Lunas".

- **Analisis dan Pelaporan:**
    1. Untuk memantau bisnis, pengguna masuk ke menu Laporan. Di sini, pengguna bisa memfilter data untuk melihat semua invoice dari pelanggan tertentu atau melihat daftar tagihan yang belum lunas.
    2. Hasil laporan ini bisa diekspor ke format CSV untuk keperluan akuntansi atau analisis lebih lanjut di luar aplikasi.

- **Logout:** Setelah selesai, pengguna bisa logout untuk keluar dari sistem dengan aman.

##  Komposisi

- Web Server (direkomendasikan XAMPP)
- PHP versi 7.4 atau lebih baru
- MySQL atau MariaDB
- Web Browser


## Langkah Instalasi

Unduh atau clone project
```bash
  git clone https://github.com/oiandin/billing/
```

Letakkan semua file proyek di dalam folder di direktori web server Anda (misalnya: D:\xampp\htdocs\billing\).

```bash
  cd billing
```

- **Setup Database**

    1. Buka phpMyAdmin.
    2. Buat database baru dengan nama billing_app.
    3. Pilih database tersebut, lalu klik tab "Import".
    4. Impor file billing_app.sql yang ada di direktori utama proyek.

- **Konfigurasi Aplikasi**
    1. Buka file config/config.php.
    2. Sesuaikan nilai DB_USER dan DB_PASS dengan username dan password database Anda (default XAMPP biasanya root dan password kosong).
PENTING: Ubah nilai BASE_URL agar sesuai dengan URL proyek Anda. Contoh: define('BASE_URL', 'http://localhost/billing');

- **Konfigurasi Web Server**
    
    Untuk menggunakan URL yang rapi (tanpa index.php), pastikan modul mod_rewrite pada Apache Anda sudah aktif.
    1. Buka file httpd.conf di XAMPP dan pastikan baris LoadModule rewrite_module modules/mod_rewrite.so tidak memiliki tanda pagar (#) di depannya.
    2. Pastikan juga AllowOverride diatur ke All untuk direktori htdocs Anda.
    3. Restart Apache setelah melakukan perubahan.
    4. Buka BASE_URL yang sudah Anda atur di browser. misalnya localhost/billing

Anda akan diarahkan ke halaman login. Silakan buat akun baru untuk memulai.



## Akun Tes

- **Email:** coba@tes.com
- **Password:** 123123

