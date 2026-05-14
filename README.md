# UJIAN KARATEKA INKANAS SUMATERA BARAT

Sistem Penunjang Keputusan (SPK) berbasis web untuk menentukan hasil ujian kenaikan tingkat karateka pada Perguruan Karate INKANAS Sumatera Barat menggunakan metode Weighted Sum Model (WSM).

## Tentang Aplikasi

Aplikasi ini dirancang untuk membantu proses penilaian ujian kenaikan tingkat karateka secara lebih cepat, objektif, dan terkomputerisasi. Sistem menggunakan metode Weighted Sum Model (WSM) untuk melakukan perhitungan nilai berdasarkan beberapa kriteria penilaian.

## Fitur Utama

* Login Admin
* CRUD Data Karateka
* CRUD Kriteria dan Sub Kriteria
* Input Penilaian Karateka
* Perhitungan Metode WSM
* Ranking Hasil Penilaian
* Filter Tahun dan Semester
* Cetak Laporan Hasil
* Dashboard Admin

## Metode yang Digunakan

Metode yang digunakan dalam sistem ini adalah:

### Weighted Sum Model (WSM)

WSM merupakan metode pengambilan keputusan yang menghitung nilai akhir berdasarkan penjumlahan bobot setiap kriteria yang telah dikalikan dengan nilai alternatif.

Rumus dasar:

```text
WSM Score = Σ (Bobot Kriteria × Nilai Alternatif)
```

## Teknologi yang Digunakan

* PHP Native
* MySQL
* Bootstrap
* JavaScript
* HTML & CSS
* XAMPP

## Struktur Kriteria

Sistem menggunakan beberapa kriteria penilaian karateka seperti:

* Kihon
* Kata
* Kumite

## Tampilan Aplikasi

### Dashboard

Tambahkan screenshot dashboard di sini.

```text
assets/img/dashboard.png
```

### Halaman Penilaian

Tambahkan screenshot halaman penilaian di sini.

```text
assets/img/penilaian.png
```

## Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/ojipra/UJIAN-KARATEKA-dss.git
```

### 2. Pindahkan Folder ke htdocs

Pindahkan folder project ke:

```text
C:/xampp/htdocs/
```

### 3. Jalankan XAMPP

Aktifkan:

* Apache
* MySQL

### 4. Import Database

* Buka phpMyAdmin
* Buat database baru
* Import file `.sql`

### 5. Jalankan Aplikasi

Buka browser:

```text
http://localhost/UJIAN-KARATEKA-dss
```

## Deployment

Aplikasi dapat dideploy menggunakan:

* InfinityFree
* 000WebHost
* Railway
* Render

## Author

### Muhammad Hozi Prayuda

* Program Studi Sistem Informasi
* Fakultas Ilmu Komputer
* Universitas Putra Indonesia "YPTK" Padang

## Repository

GitHub Repository:

[https://github.com/ojipra/UJIAN-KARATEKA-dss](https://github.com/ojipra/UJIAN-KARATEKA-dss)
