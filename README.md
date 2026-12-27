# Praktikum 13 — Testing, Debugging, Evaluasi Performa dan Usability

Yusuf Hamdani · 312510049 · I.25.3A
Teknik Informatika, Universitas Pelita Bangsa

## Deskripsi
Pengujian aplikasi Data Barang (PHP, MySQL, JavaScript) lanjutan Praktikum 10–12, ditambah pagination dan pencarian artikel dengan Fetch API.

## Tujuan
- Menguji fungsi autentikasi, pengelolaan data, dan API.
- Menemukan masalah, memperbaikinya, lalu menguji ulang.
- Mengukur performa halaman dan mengevaluasi kemudahan penggunaan.

## Fitur Aplikasi
- Registrasi, login, logout, dan pembatasan akses admin serta user.
- Tambah, tampil, ubah, dan hapus data barang beserta gambar.
- Kelola artikel melalui REST API dengan format JSON.
- Pencarian dan pagination artikel tanpa memuat ulang halaman.

## Teknologi
PHP, MySQL/MariaDB (MySQLi), HTML, CSS, JavaScript (Fetch API), XAMPP, Chrome DevTools, dan Lighthouse.

## Cara Kerja Pagination dan Pencarian
1. `assets/js/artikel-api.js` mengirim kata kunci `q` dan nomor halaman `page` ke `api/artikel-list.php`.
2. Server menghitung data yang cocok, lalu mengambil 10 data dengan `LIMIT` dan `OFFSET` memakai prepared statement.
3. Server mengirim JSON, lalu JavaScript memperbarui daftar dan tombol halaman.
4. Debounce 350 ms menunggu pengguna berhenti mengetik. Kata kunci baru selalu mulai dari halaman 1.

## Menjalankan
1. Salin folder ke `C:\xampp\htdocs\lab11_php_auth`.
2. Nyalakan Apache dan MySQL di XAMPP.
3. Siapkan database `latihan1` (tabel `users`, `data_barang`, `artikel`).
4. Buka `http://localhost/lab11_php_auth/`.

## Perbaikan
- Link logout dan login yang mengarah ke proyek lama.
- Upload hanya menerima JPG, PNG, atau WEBP maksimal 2 MB.
- Menu Artikel ditambahkan; tombol kelola barang hanya untuk admin.
- Pagination 10 data per halaman dan pencarian dengan debounce.

## Hasil
- TC-01 sampai TC-10 dan AJ-01 sampai AJ-08: PASS.
- Data Barang: 8.120 KiB sebelum optimasi, 103 kB ditransfer sesudahnya.
- Usability (3 responden): 15 dari 15 tugas berhasil, rata-rata kuesioner 4,78 dari 5.
- Saran: perbesar tombol, pisahkan menu latihan, rapikan tampilan.

## Usability
Waktu tiap tugas (login, cari daftar, tambah, ubah, logout) dalam detik:

| Responden | Waktu | Komentar |
|---|---|---|
| R1 | 10, 3, 10, 5, 3 | Desain kurang aesthetic |
| R2 | 8, 2, 10, 5, 3 | Tombol kurang besar |
| R3 | 17, 6, 15, 10, 2 | Kurang rapi karena digabung dengan latihan |

Hasil dari tiga responden tidak mewakili seluruh pengguna.

## Kesimpulan
Fungsi utama lulus seluruh pengujian. Optimasi gambar menurunkan ukuran halaman Data Barang secara besar. Yang masih perlu ditingkatkan adalah tampilan, ukuran tombol, dan pengelompokan menu.

## Pertanyaan Refleksi

**1. Apa perbedaan pengujian fungsional dan nonfungsional? Berikan contoh dari aplikasi Anda.**

Pengujian fungsional memeriksa apakah fitur menghasilkan keluaran yang benar, misalnya login, tambah barang, dan pencarian artikel. Pengujian nonfungsional memeriksa karakteristik aplikasi, misalnya ukuran halaman Data Barang, skor Lighthouse, dan kemudahan penggunaan oleh responden.

**2. Mengapa test case perlu memiliki hasil yang diharapkan dan hasil aktual?**

Hasil yang diharapkan menjadi acuan, sedangkan hasil aktual menunjukkan yang benar-benar terjadi. Dengan membandingkan keduanya, status PASS atau FAIL dapat ditentukan secara objektif.

**3. Bagaimana Anda membedakan masalah pada frontend, backend, database, dan API?**

Masalah frontend terlihat pada tampilan atau error di Console. Masalah backend terlihat dari error PHP atau status 500. Masalah database terlihat dari gagalnya koneksi atau query, misalnya saat MySQL belum dijalankan. Masalah API terlihat pada tab Network melalui URL, status code, dan isi response.

**4. Mengapa error detail tidak sebaiknya ditampilkan kepada pengguna pada lingkungan produksi?**

Detail error dapat membocorkan lokasi file, struktur database, atau konfigurasi yang bisa dimanfaatkan penyerang. Pengguna cukup menerima pesan umum, sedangkan detailnya dicatat di log.

**5. Apa indikator performa yang paling relevan untuk halaman yang Anda uji? Jelaskan alasannya.**

Ukuran transfer halaman, terutama pada Data Barang, karena gambar produk merupakan penyebab utama beban halaman. LCP juga relevan karena menunjukkan kapan konten utama terlihat, tetapi pada localhost nilainya sudah rendah.

**6. Temuan usability apa yang paling menghambat responden dan bagaimana Anda akan memperbaikinya?**

Tidak ada temuan yang menggagalkan tugas. Label menu dan tombol mendapat nilai terendah (4,33), dengan komentar tombol kurang besar dan menu tercampur latihan. Rencana perbaikannya adalah memperbesar tombol dan memisahkan menu latihan.

**7. Mengapa pengujian ulang diperlukan setelah perbaikan kode?**

Untuk memastikan masalah sudah teratasi dan perubahan tidak merusak fitur lain yang terdampak (regression testing).

## Screenshot

### 01. TC-01 Login valid
![TC-01 Login valid](Screenshot_P13/01.png)

Login dengan akun yang benar membawa pengguna ke Dashboard yang menampilkan nama, email, dan role.

### 02. TC-02 Login tidak valid
![TC-02 Login tidak valid](Screenshot_P13/02.png)

Password salah ditolak dengan pesan umum, tanpa memberi tahu bagian mana yang keliru.

### 03. TC-03 Akses tanpa sesi
![TC-03 Akses tanpa sesi](Screenshot_P13/03.png)

Dashboard yang dibuka tanpa login dialihkan ke halaman Login.

### 04. TC-04 Logout
![TC-04 Logout](Screenshot_P13/04.png)

Setelah logout, tombol Back dan refresh tetap meminta login.

### 05. TC-05 Validasi form
![TC-05 Validasi form](Screenshot_P13/05.png)

Form kosong tidak terkirim karena isian wajib diperiksa.

### 06. TC-06 Tambah data
![TC-06 Tambah data](Screenshot_P13/06.png)

Barang uji berhasil disimpan dan tampil di daftar.

### 07. TC-07 Ubah data
![TC-07 Ubah data](Screenshot_P13/07.png)

Perubahan kategori, harga, dan stok tersimpan.

### 08. TC-08 Hapus data
![TC-08 Hapus data](Screenshot_P13/08.png)

Barang uji hilang dari daftar setelah dihapus.

### 09. TC-09 API berhasil
![TC-09 API berhasil](Screenshot_P13/09.png)

Endpoint artikel mengembalikan JSON dengan success true.

### 10. TC-10 API gagal
![TC-10 API gagal](Screenshot_P13/10.png)

Endpoint POST menolak pengguna yang belum login.

### 11. Artikel halaman 1
![Artikel halaman 1](Screenshot_P13/11.png)

Halaman pertama berisi maksimal 10 artikel beserta tombol navigasi.

### 12. Artikel halaman 2
![Artikel halaman 2](Screenshot_P13/12.png)

Halaman kedua menampilkan sisa artikel.

### 13. Pencarian cocok
![Pencarian cocok](Screenshot_P13/13.png)

Pencarian hanya menampilkan judul yang cocok.

### 14. Pencarian tidak ditemukan
![Pencarian tidak ditemukan](Screenshot_P13/14.png)

Kata kunci yang tidak ada menghasilkan pesan data tidak ditemukan.

### 15. Response artikel-list.php
![Response artikel-list.php](Screenshot_P13/15.png)

Response berisi daftar data dan informasi pagination dalam format JSON.

### 16. Network halaman Artikel
![Network halaman Artikel](Screenshot_P13/16.png)

Daftar request halaman Artikel beserta ukuran dan waktunya.

### 17. Pencarian karakter %
![Pencarian karakter %](Screenshot_P13/17.png)

Karakter % diperlakukan sebagai teks biasa, bukan wildcard SQL.

### 18. Halaman di luar rentang (page=99)
![Halaman di luar rentang (page=99)](Screenshot_P13/18.png)

Permintaan page=99 dikembalikan ke halaman terakhir.

### 19. Tag HTML tampil sebagai teks
![Tag HTML tampil sebagai teks](Screenshot_P13/19.png)

Judul berisi tag HTML tidak dijalankan sebagai HTML.

### 20. Console tanpa error
![Console tanpa error](Screenshot_P13/20.png)

Tidak ada error JavaScript di Console.

### 21. Lighthouse Data Barang sebelum optimasi
![Lighthouse Data Barang sebelum optimasi](Screenshot_P13/21.png)

Skor Performance sebelum gambar diperkecil.

### 22. Temuan Lighthouse Data Barang sebelum optimasi
![Temuan Lighthouse Data Barang sebelum optimasi](Screenshot_P13/22.png)

Lighthouse menunjukkan gambar sebagai peluang penghematan terbesar.

### 23. Network Data Barang sesudah optimasi
![Network Data Barang sesudah optimasi](Screenshot_P13/23.png)

Setelah optimasi, halaman hanya mentransfer 103 kB dengan 8 request.

### 24. Temuan Lighthouse Data Barang sesudah optimasi
![Temuan Lighthouse Data Barang sesudah optimasi](Screenshot_P13/24.png)

Estimasi penghematan gambar turun menjadi 56 KiB.

### 25. Lighthouse halaman Artikel
![Lighthouse halaman Artikel](Screenshot_P13/25.png)

Skor Performance halaman Artikel 98.
