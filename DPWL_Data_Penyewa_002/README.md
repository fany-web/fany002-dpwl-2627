# DPWL - Data Penyewa (Custom MVC)

Project latihan pengelolaan Data Penyewa menggunakan Native PHP, Custom MVC, MySQLi prepared statement, dan AdminLTE 3.2.

## Persiapan
1. Jalankan Apache dan MySQL melalui Laragon.
2. Buka phpMyAdmin.
3. Import `database/db_rental_mobil.sql`.
4. Letakkan folder project di `C:\laragon\www\DPWL_Data_Penyewa_002`.
5. Periksa konfigurasi database pada `config/config.php`.
6. Buka `http://localhost/DPWL_Data_Penyewa_002/`.

## Fitur
- Read: menampilkan daftar penyewa.
- Create: menambahkan data penyewa.
- Update: mengubah data penyewa dan mengganti foto identitas.
- Delete: menghapus data penyewa.
- Upload foto KTP dan SIM A (JPG, PNG, WEBP; maksimal 2 MB).

## Struktur MVC
- `controller/`: menerima request dan mengatur alur proses.
- `model/`: mengakses database menggunakan prepared statement.
- `view/`: menampilkan halaman.
- `core/`: class dasar Controller dan Database.
- `config/`: konfigurasi, autoload, dan koneksi.
- `helper/`: fungsi bantuan URL.
- `index.php`: Front Controller.
- `.htaccess`: mengarahkan request ke Front Controller.

## Catatan penyesuaian sebelum dikumpulkan
Nama folder dan class saat ini menggunakan akhiran `002` sebagai placeholder. Ganti `002` sesuai tiga digit terakhir NIM dan sesuaikan `BASE_URL` di `config/config.php`. Cocokkan kembali nama field dengan lembar soal UTS jika terdapat rincian field yang berbeda.
