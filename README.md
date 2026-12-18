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

### Soal 2: Token dengan Hak Akses Terbatas

Status 401 Unauthorized menunjukkan bahwa pengguna belum
berhasil diautentikasi, misalnya karena tidak memiliki
token atau menggunakan token yang tidak valid.

Sementara itu, status 403 Forbidden menunjukkan bahwa
pengguna sudah berhasil diautentikasi, tetapi tidak
memiliki hak akses yang diperlukan.

Pada pengujian ini, token dengan ability konser:baca
menghasilkan status 403 karena tidak memiliki ability
pesanan:baca. Request tanpa token menghasilkan status
401, sedangkan token dengan ability pesanan:baca
menghasilkan status 200.

### Soal 3: Token Kedaluwarsa

Token yang tidak pernah kedaluwarsa berbahaya karena
apabila token tersebut bocor, pihak yang tidak berwenang
dapat terus menggunakannya untuk mengakses endpoint
yang dilindungi selama token belum dicabut.

Dengan menerapkan waktu kedaluwarsa, masa penggunaan
token menjadi terbatas sehingga dapat mengurangi risiko
penyalahgunaan token dalam jangka panjang.

### Soal 4: Ganti Kata Sandi Admin

Perubahan kata sandi melalui fitur ganti kata sandi
hanya memperbarui data password pada tabel users,
bukan nilai ADMIN_PASSWORD pada file .env.

Apabila php artisan migrate:fresh --seed dijalankan,
tabel database akan dibuat ulang dan AdminSeeder
akan membuat kembali akun admin menggunakan
ADMIN_PASSWORD yang terdapat pada file .env.

Akibatnya, kata sandi hasil perubahan sebelumnya
akan hilang dan kata sandi admin kembali mengikuti
nilai ADMIN_PASSWORD pada file .env.

### Soal 5: API CRUD Konser untuk Admin

Status 204 No Content digunakan karena proses
penghapusan konser berhasil dilakukan dan server
tidak perlu mengembalikan data pada response body.

Konser yang sudah memiliki pesanan tidak boleh
dihapus karena memiliki keterkaitan dengan data
pesanan pelanggan. Penghapusan dapat mengganggu
integritas referensial database serta menyebabkan
informasi riwayat pesanan dan laporan kehilangan
data konser yang berkaitan.

### Soal 6: API Bayar dan Batal Pesanan untuk Admin

Status pesanan diperiksa di dalam transaksi setelah
lockForUpdate() agar sistem menggunakan kondisi data
terbaru dan mencegah perubahan data secara bersamaan.

Apabila terdapat dua request pembatalan terhadap
pesanan yang sama, request kedua harus menunggu
hingga transaksi pertama selesai. Setelah penguncian
dilepas, request kedua membaca status terbaru dan
ditolak karena pesanan sudah dibatalkan.

Dengan demikian, mekanisme ini dapat mencegah race
condition, pemrosesan pesanan secara berulang, dan
pengembalian stok tiket lebih dari satu kali.

### Soal 7: API Laporan Ringkasan untuk Admin

Perhitungan di database lebih efisien karena database
dapat langsung melakukan operasi agregasi seperti
COUNT, SUM, dan GROUP BY tanpa harus mengirimkan
seluruh data pesanan ke aplikasi.

Dengan demikian, jumlah data yang ditransfer dan
penggunaan memori pada aplikasi dapat dikurangi.
Pendekatan ini juga lebih sesuai untuk menangani
jumlah data yang semakin besar.


## Latihan Debbuging 7 Modul 9
Debugging 2: Alamat API tidak terbaca
Kesalahan terjadi karena variabel API_URL pada .env tidak menggunakan awalan VITE_, sehingga nilainya terbaca sebagai undefined. Akibatnya, fetch() mengirim request ke server Vite melalui alamat /undefined/konser. Server mengembalikan HTML dengan status 200, tetapi gagal dikonversi menjadi JSON sehingga menghasilkan null dan menyebabkan error.

Debugging 3: Permintaan tanpa henti
Kesalahan terjadi karena useEffect() tidak memiliki dependency array. Setiap pemanggilan setDaftar() memperbarui state dan menyebabkan re-render, sehingga useEffect() kembali dijalankan dan mengirim request secara terus-menerus.