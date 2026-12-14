SIPERTA — Sistem Informasi Ketersediaan Pertalite
SIPERTA merupakan aplikasi mobile web untuk menampilkan informasi ketersediaan Pertalite pada SPBU. Aplikasi menyediakan peta dan daftar SPBU, pencarian informasi SPBU, serta fitur pelaporan status ketersediaan bahan bakar. Sistem dibangun menggunakan Laravel sebagai backend dan REST API sebagai penghubung antara frontend dengan server.
Fitur Utama
- Menampilkan lokasi SPBU pada peta dan daftar SPBU.
- Menampilkan informasi detail SPBU, termasuk alamat dan status ketersediaan Pertalite.
- Mencari SPBU berdasarkan informasi yang tersedia pada aplikasi.
- Menyediakan akun dengan dua peran, yaitu warga dan petugas SPBU.
- Warga dapat mengirim laporan kondisi ketersediaan Pertalite.
- Petugas hanya dapat mengirim laporan untuk SPBU yang terhubung dengan akunnya.
- Laporan warga ditampilkan sebagai laporan warga terbaru dan tidak langsung mengubah status resmi SPBU.
- Laporan dari petugas SPBU yang berwenang digunakan untuk memperbarui status resmi SPBU.
- Menyediakan autentikasi berbasis token menggunakan Laravel Sanctum.
Teknologi yang Digunakan
- Backend: PHP dan Laravel
- API: REST API
- Autentikasi API: Laravel Sanctum
- Frontend: HTML, CSS, JavaScript, dan Tailwind CSS
- Peta: Leaflet
- Database: SQLite sebagai konfigurasi awal Laravel; MySQL dapat digunakan dengan menyesuaikan konfigurasi .env.
- Data awal SPBU: berkas database/data/spbu.csv
Tampilan Aplikasi
Bagian berikut dapat diisi dengan tangkapan layar aplikasi setelah dokumentasi visual selesai diambil.
- (Gambar tampilan halaman utama pada laptop)
- (Gambar tampilan peta dan daftar SPBU pada laptop)
- (Gambar tampilan aplikasi pada HP)
- (Gambar tampilan halaman masuk)
- (Gambar tampilan akun warga dan formulir laporan)
- (Gambar tampilan akun petugas dan formulir laporan)
- (Gambar tampilan hasil perubahan status SPBU)
Persyaratan
Pastikan perangkat telah memasang:
1. PHP 8.2 atau versi yang kompatibel dengan proyek.
2. Composer.
3. MySQL jika memilih menggunakan MySQL.
4. Browser modern.
Periksa instalasi PHP dan Composer melalui terminal:
php -v
composer -V
Langkah Pemasangan
1. Membuat proyek Laravel
composer create-project laravel/laravel siperta
cd siperta
2. Memasang dukungan API dan Sanctum
php artisan install:api
Ikuti instruksi terminal jika diminta menjalankan migrasi.
3. Menyalin berkas proyek
Salin isi folder proyek SIPERTA ke folder siperta yang telah dibuat. Jika sistem meminta konfirmasi, timpa berkas yang memiliki nama sama.
4. Mengatur database
Konfigurasi awal menggunakan SQLite. Pastikan konfigurasi pada .env menggunakan koneksi SQLite. Jika berkas database belum tersedia, buat berkas kosong bernama database/database.sqlite.

Contoh perintah PowerShell dari direktori proyek:
New-Item database/database.sqlite -ItemType File
Jika memilih MySQL, buat database terlebih dahulu, kemudian sesuaikan variabel DB_* pada .env dengan konfigurasi MySQL yang digunakan.
5. Mengisi database
php artisan migrate:fresh --seed
Perintah tersebut membuat ulang tabel dan mengisi data awal dari database/data/spbu.csv, termasuk akun contoh. Perhatian: migrate:fresh menghapus seluruh tabel beserta data sebelumnya. Jangan menjalankannya pada database yang berisi data penting.
6. Menjalankan server
php artisan serve --host=0.0.0.0
Biarkan terminal server tetap berjalan selama aplikasi digunakan.
7. Membuka aplikasi
Pada laptop yang menjalankan server, buka:
http://localhost:8000/siperta/index.html
Untuk mengakses dari HP yang berada pada jaringan Wi-Fi yang sama, gunakan alamat IP laptop:
http://IP-LAPTOP:8000/siperta/index.html
Ganti IP-LAPTOP dengan alamat IPv4 laptop yang aktif. Pastikan laptop dan HP berada pada jaringan yang saling terhubung serta firewall mengizinkan koneksi ke port 8000. Jika menggunakan hotspot HP, periksa kembali alamat IPv4 dan pengaturan isolasi/perizinan jaringan pada perangkat.
Akun Contoh
Peran	Email	Password	Keterangan
Warga	warga@siperta.test	warga123	Mengirim laporan warga
Petugas	petugas@siperta.test	petugas123	Akun petugas untuk SPBU Contoh 1


Akun tersebut merupakan akun demonstrasi yang dibuat oleh seeder. Jangan gunakan kredensial contoh untuk lingkungan produksi.
REST API
Metode	Endpoint	Keterangan	Autentikasi
POST	/api/register	Registrasi akun	Tidak
POST	/api/login	Login dan memperoleh token	Tidak
POST	/api/logout	Logout dan menghapus token aktif	Ya
GET	/api/spbu	Mengambil daftar SPBU	Tidak
GET	/api/spbu/{id}	Mengambil detail SPBU	Tidak
POST	/api/laporan	Mengirim laporan kondisi SPBU	Ya


Untuk endpoint yang memerlukan autentikasi, sertakan token pada header:
Authorization: Bearer TOKEN
Contoh body JSON untuk mengirim laporan:
{
  "spbu_id": 1,
  "status": "tersedia"
}
Nilai status yang digunakan adalah tersedia, menipis, atau habis. Endpoint dapat diuji menggunakan Postman atau curl.
Penerapan Konsep Pemrograman Berorientasi Objek
- Enkapsulasi: model Eloquent mengatur atribut melalui fillable, hidden, dan casts.
- Abstraksi: interface Pelapor menetapkan kontrak perilaku pelaporan.
- Pewarisan: model seperti User, Spbu, dan Laporan menggunakan pewarisan dari kelas dasar Laravel yang sesuai.
- Polimorfisme: WargaPelapor dan PetugasPelapor mengimplementasikan metode laporkan() dengan perilaku berbeda. Pemilihan perilaku dilakukan melalui User::pelapor().
Catatan
- Peta pada tampilan aplikasi memerlukan koneksi internet karena menggunakan layanan/pustaka Leaflet dan sumber peta eksternal.
- Akses dari HP memerlukan laptop dan server Laravel tetap menyala.
- Alamat IP laptop dapat berubah ketika berpindah jaringan atau menyambungkan ulang hotspot.
- README ini menjelaskan pemasangan dan penggunaan untuk kebutuhan pengembangan/demonstrasi lokal, bukan konfigurasi deployment produksi.
