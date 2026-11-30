SIPERTA versi Laravel + REST API

LANGKAH PEMASANGAN
1. Pasang PHP 8.2+, Composer, dan (opsional) MySQL. Cek dengan: php -v dan composer -V
2. Buat proyek Laravel baru:   composer create-project laravel/laravel siperta
3. Masuk folder:               cd siperta
4. Pasang API + Sanctum:       php artisan install:api     (jawab yes jika ditanya migrasi)
5. Salin isi folder zip ini ke folder siperta dan pilih timpa (replace) bila diminta.
6. Database: bawaan Laravel memakai SQLite sehingga tidak perlu setup. Untuk MySQL ubah DB_* di file .env.
7. Isi database:               php artisan migrate:fresh --seed
8. Jalankan server:            php artisan serve --host=0.0.0.0
9. Buka di browser:            http://localhost:8000/siperta/index.html
   Di HP (satu Wi-Fi):         http://IP-LAPTOP:8000/siperta/index.html

AKUN CONTOH
warga@siperta.test / warga123 (warga), petugas@siperta.test / petugas123 (petugas SPBU Contoh 1)

ENDPOINT API
POST /api/register, POST /api/login, POST /api/logout (token)
GET /api/spbu, GET /api/spbu/{id}
POST /api/laporan (token) dengan body JSON: spbu_id, status (tersedia/menipis/habis)
Kirim token di header:  Authorization: Bearer TOKEN
Uji cepat dengan Postman atau curl.

KONSEP PBO
Enkapsulasi: model Eloquent (fillable, hidden, casts). Abstraksi: interface Pelapor.
Pewarisan: model mewarisi Model/Authenticatable. Polimorfisme: WargaPelapor dan PetugasPelapor
mengimplementasikan laporkan() dengan perilaku berbeda, dipilih oleh User::pelapor().

CATATAN
Data SPBU di seeder hanyalah contoh, ganti dengan SPBU nyata. Tampilan HP memuat Leaflet dari internet.
