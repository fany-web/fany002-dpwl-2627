# UTS DPWL - Data Penyewa (NIM akhir 002)

Project ini disusun berdasarkan UJIAN KLS SABTU.pdf. Nama field dan file menggunakan akhiran NIM `002`.

## Struktur file utama
- `controller/Penyewa_C002.php`
- `model/Penyewa_M002.php`
- `view/penyewa/create_penyewaview002.php`
- `view/penyewa/edit_penyewaview002.php`
- `view/penyewa/daftarp penyewa.php`

## Instalasi Laragon
1. Ekstrak folder `DPWL_Penyewa_MVC_002` ke `C:\\laragon\\www`.
2. Jalankan Apache dan MySQL di Laragon.
3. Buka phpMyAdmin, pilih Import, lalu impor `database/db_penyewa.sql`.
4. Sesuaikan `config/config.php` jika nama folder diubah.
5. Buka `http://localhost/DPWL_Penyewa_MVC_002/`.

## CRUD
Halaman daftar: `index.php?url=penyewa/index`
Tambah: `index.php?url=penyewa/tambah`
Edit dan hapus tersedia dari halaman daftar.

## Integrasi menu proyek pertemuan 1-5
Soal meminta halaman penyewa dibuka melalui menu aplikasi yang telah dibuat selama lima pertemuan. Pada menu utama proyek dosen, tambahkan tautan berikut pada bagian menu yang sesuai:
`<a href="http://localhost/DPWL_Penyewa_MVC_002/index.php?url=penyewa/index">Data Penyewa</a>`

Jika project pertemuan 1-5 sudah memiliki front controller, database, layout, atau helper sendiri, gabungkan controller, model, dan view ini ke struktur project tersebut; jangan mengganti menu dan template utama dengan template baru ini.

## Catatan
- Kolom mengikuti nama dan panjang yang tertulis pada soal, termasuk `almt_lngkp002 VARCHAR(20)`.
- Password diproses menggunakan `password_hash()` sebelum disimpan.
- File foto menerima JPG/PNG maksimal 2 MB.
- Jalankan pada PHP 8+ dengan ekstensi PDO MySQL aktif.
