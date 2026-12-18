## Catatan artisan serve dan composer run dev
Modul ini cukup memakai php artisan serve karena tidak ada file yang perlu dikompilasi, sehingga Vite tidak diperlukan.

## Versi Tools
•⁠  ⁠PHP: 8.5.12
•⁠  ⁠Composer: 2.10.3
•⁠  ⁠Laravel Installer: 5.32.0

## Unguided Modul 8

### Soal 1: Filter Konser Berdasarkan Kota

Filter ini aman dari SQL injection karena menggunakan
method where() pada Eloquent Query Builder yang menerapkan
parameter binding. Nilai kota yang berasal dari pengguna
diperlakukan sebagai data, bukan sebagai bagian dari
perintah SQL, sehingga pengguna tidak dapat memanipulasi
struktur query melalui parameter tersebut.

## Latihan Debbuging 7 Modul 9
Debugging 2: Alamat API tidak terbaca
Kesalahan terjadi karena variabel API_URL pada .env tidak menggunakan awalan VITE_, sehingga nilainya terbaca sebagai undefined. Akibatnya, fetch() mengirim request ke server Vite melalui alamat /undefined/konser. Server mengembalikan HTML dengan status 200, tetapi gagal dikonversi menjadi JSON sehingga menghasilkan null dan menyebabkan error.

Debugging 3: Permintaan tanpa henti
Kesalahan terjadi karena useEffect() tidak memiliki dependency array. Setiap pemanggilan setDaftar() memperbarui state dan menyebabkan re-render, sehingga useEffect() kembali dijalankan dan mengirim request secara terus-menerus.