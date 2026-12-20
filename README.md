# Praktikum 12 — Integrasi API dan Web Dinamis

**Laporan Tugas Praktikum Pemrograman Web**  
**Integrasi API, JSON, HTTP Method, dan Fetch/AJAX**

## Informasi Praktikum

| Keterangan | Detail |
| --- | --- |
| Nama | Yusuf Hamdani |
| NIM | 312510049 |
| Kelas | I.25.3D |
| Program Studi | Teknik Informatika |
| Fakultas | Fakultas Teknik |
| Universitas | Universitas Pelita Bangsa |
| Repository | [Lab12Web](https://github.com/yusufhamdani865-code/Lab12Web) |

## Deskripsi

Praktikum 12 membahas penerapan integrasi API dan web dinamis menggunakan REST API, JSON, HTTP Method, serta Fetch/AJAX. Praktikum ini merupakan pengembangan lanjutan dari project `lab11_php_auth` dengan memisahkan endpoint backend PHP untuk pertukaran data JSON murni di folder `api/` (`artikel.php` dan `post_handler.php`), halaman modul artikel di `modules/artikel/index.php`, serta file JavaScript di folder `assets/js/artikel-api.js` untuk melakukan komunikasi asinkron dari sisi client tanpa harus memuat ulang seluruh halaman browser.

Sesuai arahan dosen pengampu, project dan database dari praktikum sebelumnya (`lab11_php_auth`) tetap digunakan kembali dengan menambahkan seluruh fitur baru Praktikum 12. Struktur modular yang sudah dibangun sebelumnya juga tetap dipertahankan sehingga logika CRUD, routing, dan autentikasi dari Praktikum 10 dan 11 dapat berjalan berdampingan tanpa gangguan.

## Tujuan Praktikum

* Memahami arsitektur *client-server* dan alur komunikasi *request–response* HTTP secara asinkron.
* Memahami konsep API, REST API, Endpoint, dan format pertukaran data JSON.
* Memahami penggunaan HTTP Method (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) dan HTTP Status Codes.
* Membuat endpoint API backend berbasis PHP yang mengembalikan respons JSON murni.
* Menerapkan penanganan error (`try-catch`) dan mempertahankan enkapsulasi pada class `Database`.
* Mengonsumsi API dari sisi frontend menggunakan JavaScript Fetch API secara asinkron.
* Menerapkan manipulasi DOM yang aman (`createElement` dan `textContent`) untuk mencegah serangan XSS.
* Menerapkan validasi sisi server, autentikasi sesi, proteksi CSRF, serta *prepared statements* MySQLi untuk mencegah SQL Injection.
* Menguji endpoint API (skenario sukses maupun error) menggunakan Postman atau Thunder Client.

## Teknologi dan Peralatan

* **PHP** — membangun endpoint REST API di sisi backend (`api/artikel.php` dan `api/post_handler.php`).
* **JavaScript (Fetch API / AJAX)** — mengirim request asinkron dan merender data JSON secara dinamis di sisi frontend (`assets/js/artikel-api.js`).
* **JSON** — format standar pertukaran data antara server dan client.
* **MySQL** — menyimpan dan mengelola data artikel pada database.
* **XAMPP & Apache** — menyediakan server lokal untuk menjalankan aplikasi PHP.
* **Visual Studio Code** — menulis dan mengedit kode program.
* **phpMyAdmin** — mengelola database dan memeriksa struktur tabel `artikel`.
* **Postman / Thunder Client** — menguji endpoint API, HTTP Method, header, payload JSON, dan status code.
* **Web Browser** — menjalankan dan menguji tampilan halaman web dinamis.

## Struktur Repository

```text
lab11_php_auth/
├── api/
│   ├── artikel.php
│   └── post_handler.php
├── assets/
│   ├── css/
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   ├── Form.php
│   ├── Mahasiswa.php
│   └── Mobil.php
├── gambar/
├── latihan/
├── modules/
│   ├── artikel/
│   │   └── index.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── barang/
│   └── dashboard/
│       └── index.php
├── Screenshot/
├── Screenshot_P11/
├── Screenshot_P12/
│   ├── SS1.png
│   ├── SS2.png
│   ├── SS3.png
│   ├── SS4.png
│   ├── SS5.png
│   └── SS6.png
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── .htaccess
├── config.php
├── index.php
└── README.md
```

## Persiapan dan Cara Menjalankan

1. Pastikan XAMPP sudah terpasang pada komputer.
2. Simpan folder project `lab11_php_auth` di dalam direktori `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
4. Buka phpMyAdmin dan pastikan database beserta tabel `users` dan `artikel` sudah tersedia.
5. Buka folder project menggunakan Visual Studio Code.
6. Jalankan aplikasi melalui browser dengan alamat berikut:

```text
http://localhost/lab11_php_auth/
```

Endpoint REST API artikel dapat diuji melalui browser, Postman, atau Thunder Client pada alamat berikut:

```text
http://localhost/lab11_php_auth/api/artikel.php
```

## Materi dan Implementasi

### 1. Konsep Utama REST API

* **API (*Application Programming Interface*)** — antarmuka komunikasi antarperangkat lunak, misalnya ketika frontend meminta daftar artikel ke backend.
* **REST API** — gaya perancangan API berbasis *resource* dengan memanfaatkan standar protokol HTTP (contoh: `/api/artikel`).
* **Endpoint** — alamat spesifik dari sebuah *resource* yang bertugas menerima request dari client (contoh: `GET /api/artikel`).
* **JSON (*JavaScript Object Notation*)** — format pertukaran data berbentuk teks ringan yang mudah dibaca oleh manusia maupun mesin.

### 2. HTTP Method & Operasi CRUD

| Method | Fungsi | Contoh Penggunaan |
| --- | --- | --- |
| `GET` | Read (Membaca data) | Mengambil daftar artikel dari database |
| `POST` | Create (Membuat data baru) | Menambahkan artikel baru melalui form/payload JSON |
| `PUT` | Replace (Mengganti resource) | Mengganti seluruh data artikel berdasarkan ID |
| `PATCH` | Update (Memperbarui sebagian) | Mengubah sebagian data, misalnya hanya judul artikel |
| `DELETE` | Delete (Menghapus data) | Menghapus satu artikel berdasarkan ID |

### 3. HTTP Status Codes

| Status Code | Keterangan |
| --- | --- |
| `200 OK` | Request berhasil diproses dan server mengembalikan data |
| `201 Created` | Request `POST` berhasil dan data baru telah dibuat |
| `400 Bad Request` | Request ditolak karena input tidak valid atau parameter wajib kosong |
| `401 Unauthorized` | Akses ditolak karena pengguna belum login atau autentikasi gagal |
| `403 Forbidden` | Pengguna dikenali, tetapi tidak memiliki hak akses (otorisasi) |
| `404 Not Found` | Endpoint atau resource data yang diminta tidak tersedia |
| `405 Method Not Allowed` | HTTP Method yang digunakan tidak didukung oleh endpoint |
| `500 Internal Server Error` | Terjadi kesalahan sistem atau kegagalan koneksi database di server |

### 4. Endpoint `GET` & Penanganan Error (`api/artikel.php`)

* Menetapkan header respons secara eksplisit dengan `header('Content-Type: application/json; charset=utf-8');`.
* Memvalidasi method HTTP (`$_SERVER['REQUEST_METHOD'] !== 'GET'`), dan mengembalikan status `405` jika method tidak sesuai.
* Menjalankan query SQL untuk mengambil data artikel dan mengubahnya menjadi JSON menggunakan `json_encode($data, JSON_UNESCAPED_UNICODE)`.
* Membungkus proses database dalam blok `try { ... } catch (Throwable $e)` agar detail error dicatat via `error_log()` dan client hanya menerima pesan umum dengan status `500`.
* Menjaga enkapsulasi class `Database` dengan memanggil method publik (misalnya `$db->getAllArticles()`), bukan mengakses properti `$conn` yang bersifat `private`/`protected` secara langsung.

### 5. Konsumsi API Asinkron & Safe DOM (`assets/js/artikel-api.js`)

Alur kerja fungsi `loadArtikel()` menggunakan Fetch API pada halaman `modules/artikel/index.php`:

1. Menampilkan indikator pemuatan awal (`Memuat data...`) pada container.
2. Memanggil `await fetch(...)` dan memvalidasi status HTTP melalui `!response.ok`.
3. Mengurai respons JSON dengan `await response.json()` dan memeriksa status payload.
4. Merender data ke halaman atau menampilkan pesan error yang ramah di blok `catch`.

Untuk keamanan frontend, manipulasi DOM disarankan menggunakan `replaceChildren()`, `createElement()`, dan `textContent` alih-alih `innerHTML` guna mencegah kerentanan **XSS (*Cross-Site Scripting*)**, menghindari *re-parsing* total, serta menjaga *event listener* yang sudah terpasang.

### 6. Endpoint `POST`, Autentikasi Sesi, dan Prepared Statements (`api/post_handler.php`)

* Memastikan request menggunakan method `POST` dan memeriksa sesi login aktif (`session_status() !== PHP_SESSION_ACTIVE` lalu cek `$_SESSION['user']`). Jika belum login, server mengembalikan JSON error dengan status `401 Unauthorized` (bukan redirect HTML).
* Membaca payload JSON mentah melalui `json_decode(file_get_contents('php://input'), true)` lalu membersihkan input menggunakan `trim()`.
* Memvalidasi input wajib di sisi server; jika kosong, kembalikan `400 Bad Request`.
* Menggunakan **MySQLi Prepared Statements** (`prepare()` dan `bind_param()`) untuk mencegah SQL Injection, lalu mengembalikan status `201 Created` beserta ID data baru jika berhasil.

### 7. Pengiriman Data Form via Fetch `POST`

Pada sisi frontend (`assets/js/artikel-api.js`), pengiriman formulir artikel ditangani secara asinkron:

* Memanggil `e.preventDefault()` pada *event listener* `submit` agar halaman tidak melakukan reload.
* Merangkai nilai input judul dan isi ke dalam objek JavaScript, lalu mengubahnya menjadi string JSON dengan `JSON.stringify(payload)`.
* Mengirim request `fetch()` dengan `method: 'POST'` dan header `'Content-Type': 'application/json'`.
* Setelah respons berhasil (`res.ok`), mengosongkan form dengan `form.reset()` dan memanggil kembali `loadArtikel()` agar daftar artikel otomatis terbarui.

### 8. Endpoint `PUT`/`PATCH` dan `DELETE`

* ID resource dikirim melalui query string URL (contoh: `api/artikel.php?id=5`) dan divalidasi ketat menggunakan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`. Jika ID tidak valid atau `< 1`, server mengembalikan `400 Bad Request`.
* Operasi `UPDATE` dan `DELETE` wajib menggunakan *prepared statement*, dilindungi autentikasi, otorisasi, serta proteksi CSRF.
* Pada operasi `DELETE`, periksa `$stmt->affected_rows > 0` untuk memastikan baris benar-benar terhapus sebelum mengirim respons JSON sukses.

### 9. Pengujian API & Simulasi Error

Sebelum terhubung penuh ke frontend, endpoint diuji secara terpisah dengan Postman atau Thunder Client untuk memastikan:

* **`GET` (200 OK):** Mengembalikan array JSON artikel dan header `Content-Type: application/json`; jika tabel kosong tetap mengembalikan `[]` tanpa error server.
* **`POST` (201 Created):** Mengirim *raw body* JSON dengan header `Content-Type: application/json` dan sesi login valid berhasil menyimpan data ke database.
* **Skenario error:** `401 Unauthorized` saat tanpa login, `400 Bad Request` saat input wajib kosong, `405 Method Not Allowed` saat method tidak didukung, dan `500 Internal Server Error` saat koneksi database bermasalah.

### 10. Praktik Utama Keamanan API

* **Validasi Server-Side Mutlak:** Validasi JavaScript hanya untuk kenyamanan UI; validasi utama tetap di server.
* **Prepared Statements:** Wajib digunakan pada setiap query untuk memblokir SQL Injection.
* **Manajemen Error Aman:** Jangan membocorkan detail *exception* atau struktur database mentah kepada client.
* **Autentikasi, Otorisasi & CSRF:** Lindungi endpoint tulis (`POST`/`PUT`/`DELETE`) dan request berbasis cookie session.
* **Kerahasiaan Data:** Jangan menyimpan *secret key* di JavaScript frontend dan jangan pernah mengirim data sensitif seperti `password_hash` di dalam respons JSON.

## Pengujian Aplikasi

Pengujian yang dilakukan pada Praktikum 12 meliputi:

* Pemeriksaan struktur folder project modular `lab11_php_auth` (`api/`, `assets/js/`, `modules/artikel/`, dan `Screenshot_P12/`).
* Pemeriksaan struktur tabel `artikel` di phpMyAdmin.
* Pengujian endpoint `GET` API artikel untuk memastikan respons JSON valid.
* Pengujian tampilan halaman artikel (`modules/artikel/index.php`) yang memuat data secara dinamis.
* Pengujian penambahan artikel baru melalui integrasi API.
* Verifikasi data artikel yang berhasil tersimpan pada database MySQL.

## Dokumentasi Hasil Praktikum

Screenshot hasil pengerjaan Praktikum 12 disimpan secara terpisah di folder `Screenshot_P12/` agar tidak tercampur dengan dokumentasi Praktikum 10 dan 11.

### 1. Struktur Project dan Database

**SS1 — Struktur Folder Project**

Menampilkan susunan folder dan file project `lab11_php_auth` setelah penambahan direktori `api/`, `assets/js/`, `modules/artikel/`, dan `Screenshot_P12/`.

![SS1](Screenshot_P12/SS1.png)

**SS2 — Struktur Tabel Artikel**

Menampilkan struktur tabel `artikel` pada database MySQL yang digunakan oleh endpoint REST API.

![SS2](Screenshot_P12/SS2.png)

### 2. Pengujian API dan Halaman Artikel

**SS3 — Pengujian API GET**

Menampilkan hasil pengujian endpoint `GET` API artikel yang mengembalikan respons dalam format JSON.

![SS3](Screenshot_P12/SS3.png)

**SS4 — Halaman Artikel**

Menampilkan halaman artikel di browser yang mengambil dan merender data secara dinamis dari API.

![SS4](Screenshot_P12/SS4.png)

### 3. Pengujian Tambah Data dan Database

**SS5 — Artikel Berhasil Ditambahkan**

Menampilkan hasil pengujian penambahan artikel baru melalui integrasi API pada aplikasi.

![SS5](Screenshot_P12/SS5.png)

**SS6 — Data Artikel di Database**

Menampilkan data artikel baru yang berhasil tersimpan di tabel `artikel` pada database MySQL.

![SS6](Screenshot_P12/SS6.png)

## Kesimpulan

Praktikum Integrasi API dan Web Dinamis memberikan pemahaman mengenai cara membangun komunikasi *client-server* secara asinkron menggunakan REST API, JSON, HTTP Method, dan Fetch/AJAX. Dengan memisahkan endpoint backend PHP (`api/artikel.php` dan `api/post_handler.php`), halaman modul (`modules/artikel/index.php`), serta konsumsi data di sisi frontend (`assets/js/artikel-api.js`), aplikasi dapat memperbarui data secara dinamis tanpa harus memuat ulang seluruh halaman.

Selain fungsionalitas CRUD melalui API, praktikum ini juga menekankan pentingnya penerapan standar keamanan API, mulai dari validasi sisi server, autentikasi sesi, proteksi CSRF, *prepared statements*, manipulasi DOM yang aman untuk mencegah XSS, hingga penanganan error yang tidak membocorkan informasi sensitif server.

## Repository

Repository GitHub praktikum: **[Lab12Web](https://github.com/yusufhamdani865-code/Lab12Web)**

```bash
git clone [https://github.com/yusufhamdani865-code/Lab12Web.git](https://github.com/yusufhamdani865-code/Lab12Web.git)
```

Repository ini digunakan untuk menyimpan source code (folder pengembangan lokal `lab11_php_auth`), folder screenshot `Screenshot_P12/`, dan dokumentasi hasil pengerjaan Praktikum 12 — Integrasi API dan Web Dinamis.

---

*Praktikum Pemrograman Web · Teknik Informatika · Universitas Pelita Bangsa*
