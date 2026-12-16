# EduAssist — Sistem Informasi Bantuan Pendidikan

EduAssist merupakan aplikasi berbasis web untuk membantu sekolah mengelola pengajuan bantuan biaya pendidikan, verifikasi dokumen, penilaian awal, serta pencatatan hasil survei siswa secara terintegrasi.

Aplikasi ini dikembangkan untuk memenuhi tugas seleksi Software Engineer (Take Home Test).

## 1. Pemahaman Permasalahan

Proses pengajuan bantuan pendidikan secara manual memiliki beberapa permasalahan:

- Pengumpulan data dan dokumen siswa belum terintegrasi.
- Operator harus memasukkan data siswa secara manual ke Microsoft Excel.
- Risiko kesalahan dan duplikasi penginputan data.
- Penilaian awal membutuhkan waktu dan tenaga yang besar.
- Potensi inkonsistensi dalam menentukan prioritas siswa.
- Sulit memantau perkembangan status pengajuan.

Dengan jumlah siswa lebih dari 1.000 orang, diperlukan sistem yang menyederhanakan administrasi dan membantu asesor melakukan penilaian awal secara konsisten.

## 2. Pendekatan Penyelesaian

EduAssist menyediakan sistem terpusat bagi siswa, operator, dan asesor. Sistem mengotomasi penilaian awal menggunakan metode penilaian berbobot (Weighted Scoring) berdasarkan kondisi ekonomi keluarga siswa.

Hasil penilaian digunakan sebagai rekomendasi awal untuk menentukan prioritas survei rumah, bukan sebagai keputusan mutlak penerimaan bantuan.

## 3. Fitur Utama

- Autentikasi dan pembatasan hak akses berdasarkan peran.
- Pengajuan bantuan pendidikan.
- Pengunggahan dokumen pendukung ke penyimpanan privat.
- Verifikasi dokumen.
- Perbaikan dan pengiriman ulang pengajuan.
- Pencegahan duplikasi pengajuan aktif.
- Penilaian awal otomatis.
- Pemeringkatan hasil penilaian siswa.
- Pengelolaan hasil survei rumah.
- Pencatatan keputusan akhir kelayakan.
- Dasbor statistik dan pemantauan progres pengajuan.
- Pencarian, penyaringan, dan paginasi data.
- Penyediaan data sintetis melalui seeder.

## 4. Peran Pengguna

| Peran | Tanggung jawab |
|---|---|
| Siswa (Student) | Membuat pengajuan, mengunggah dokumen, memperbaiki pengajuan, dan memantau status. |
| Operator | Memeriksa data dan dokumen, melakukan verifikasi atau meminta perbaikan. |
| Asesor (Assessor) | Meninjau hasil penilaian, menentukan prioritas survei, dan mencatat keputusan akhir berdasarkan hasil survei. |

## 5. Alur Proses Bisnis

1. Siswa masuk ke aplikasi.
2. Siswa mengisi informasi ekonomi keluarga dan mengunggah SKTM.
3. Operator memeriksa data dan dokumen pengajuan.
4. Jika dokumen belum sesuai, operator memberikan catatan perbaikan.
5. Siswa memperbaiki dan mengirim ulang pengajuan.
6. Setelah dokumen diverifikasi, sistem menghitung skor secara otomatis.
7. Sistem menghasilkan rekomendasi awal berdasarkan skor.
8. Asesor meninjau hasil penilaian dan menentukan kandidat survei rumah.
9. Asesor mencatat hasil survei dan keputusan akhir.
10. Siswa dapat melihat status akhir pengajuannya.

## 6. Metode Penilaian

Sistem menggunakan metode penilaian berbobot dengan empat kriteria berikut.

| Kriteria | Bobot |
|---|---:|
| Penghasilan orang tua | 40% |
| Jumlah tanggungan | 25% |
| Pekerjaan orang tua | 20% |
| Status rumah | 15% |
| **Total** | **100%** |

Rumus:

`Skor akhir = (Nilai penghasilan × 0,40) + (Nilai tanggungan × 0,25) + (Nilai pekerjaan × 0,20) + (Nilai status rumah × 0,15)`

### Penghasilan Orang Tua

| Penghasilan bulanan | Nilai |
|---|---:|
| ≤ Rp1.000.000 | 100 |
| > Rp1.000.000 sampai Rp2.000.000 | 80 |
| > Rp2.000.000 sampai Rp3.000.000 | 60 |
| > Rp3.000.000 sampai Rp4.000.000 | 40 |
| > Rp4.000.000 | 20 |

### Jumlah Tanggungan

| Jumlah tanggungan | Nilai |
|---|---:|
| 1 | 20 |
| 2 | 40 |
| 3 | 60 |
| 4 | 80 |
| 5 atau lebih | 100 |

### Pekerjaan Orang Tua

| Pekerjaan | Nilai |
|---|---:|
| Tidak bekerja | 100 |
| Pekerja tidak tetap | 80 |
| Wiraswasta | 60 |
| Pekerja tetap | 40 |

### Status Rumah

| Status rumah | Nilai |
|---|---:|
| Menumpang | 100 |
| Kontrak atau sewa | 80 |
| Milik sendiri | 40 |

### Ketentuan Rekomendasi

| Skor akhir | Rekomendasi |
|---|---|
| ≥ 70 | Direkomendasikan untuk survei rumah |
| Di bawah 70 | Memerlukan tinjauan lebih lanjut oleh asesor |

### Contoh Perhitungan

Seorang siswa memiliki penghasilan orang tua Rp1.000.000 per bulan, empat tanggungan, orang tua bekerja tidak tetap, dan rumah berstatus sewa.

| Kriteria | Perhitungan | Skor berbobot |
|---|---|---:|
| Penghasilan | 100 × 0,40 | 40 |
| Tanggungan | 80 × 0,25 | 20 |
| Pekerjaan | 80 × 0,20 | 16 |
| Status rumah | 80 × 0,15 | 12 |
| **Total** | | **88** |

**Rekomendasi:** dilanjutkan ke tahap survei rumah.

Bobot, kategori nilai, dan batas skor merupakan asumsi demonstrasi yang perlu divalidasi pihak sekolah sebelum digunakan dalam operasional sebenarnya.

## 7. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman sisi server |
| Laravel 12 | Kerangka kerja aplikasi |
| MySQL | Basis data relasional |
| Laravel Breeze | Autentikasi |
| Blade | Templat antarmuka sisi server |
| Bootstrap 5 | Antarmuka pengguna |
| Bootstrap Icons | Ikon antarmuka |
| JavaScript | Interaksi sisi pengguna |
| Composer | Pengelolaan dependensi PHP |
| Vite | Pengelolaan aset antarmuka |
| Git | Pengendalian versi kode |

## 8. Arsitektur Aplikasi

Aplikasi menggunakan arsitektur monolit modular berbasis MVC dengan pemisahan logika bisnis pada lapisan layanan (Service Layer).

Alur permintaan secara umum:

`Pengguna → Route → Middleware → Form Request → Controller → Service / Eloquent Model → Basis Data`

### Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Services/
database/
├── migrations/
└── seeders/
resources/
└── views/
    ├── applications/
    ├── assessments/
    ├── auth/
    ├── components/
    ├── layouts/
    └── surveys/
public/
└── css/
routes/
├── auth.php
└── web.php
```

## 9. Keputusan Teknis dan Alasannya

### Laravel dan Arsitektur Monolit

Laravel menyediakan autentikasi, perutean, validasi, ORM, migrasi, dan penyimpanan berkas dalam satu kerangka kerja. Arsitektur monolit dipilih untuk mengurangi kompleksitas pengembangan dan pemasangan aplikasi sesuai batas waktu tugas.

### Lapisan Layanan

Logika penilaian dipisahkan ke `AssessmentService` agar tidak bercampur dengan controller serta lebih mudah dipelihara dan dikembangkan.

### Basis Data Relasional

MySQL dipilih karena data siswa, pengajuan, penilaian, dan survei memiliki hubungan terstruktur. Foreign key dan unique constraint digunakan untuk menjaga integritas hubungan data.

### Pembatasan Hak Akses

Middleware membatasi akses berdasarkan peran pengguna. Pemeriksaan kepemilikan pengajuan diterapkan agar siswa tidak dapat mengakses pengajuan siswa lain.

### Transaksi Basis Data

Transaksi digunakan pada verifikasi, penilaian, dan penyimpanan hasil survei untuk menjaga konsistensi data apabila terjadi kegagalan proses.

### Pencegahan Duplikasi

Setiap siswa dibatasi memiliki satu pengajuan aktif. Penguncian pesimistis melalui `lockForUpdate` diterapkan pada proses pembuatan pengajuan untuk mencegah kondisi persaingan (race condition) akibat permintaan bersamaan melalui alur tersebut.

### Penyimpanan Dokumen Privat

Dokumen SKTM disimpan pada penyimpanan lokal privat dan diakses melalui endpoint yang menerapkan pemeriksaan hak akses.

### Paginasi dan Eager Loading

Paginasi membatasi jumlah data per halaman. Eager loading mengurangi potensi kueri N+1 ketika mengambil data relasi.

### Komponen Blade yang Dapat Digunakan Kembali

Komponen Blade mengurangi duplikasi kode antarmuka, seperti penanda status, linimasa pengajuan, dan formulir pengajuan.

## 10. Perancangan Basis Data

### Diagram Relasi Entitas (ERD)

![Diagram Relasi Entitas EduAssist](docs/screenshots/erd.png)

Basis data terdiri dari lima tabel utama:

| Tabel | Keterangan |
|---|---|
| `users` | Informasi akun dan peran pengguna. |
| `students` | Informasi profil siswa. |
| `applications` | Informasi pengajuan bantuan pendidikan. |
| `assessments` | Hasil perhitungan penilaian awal. |
| `surveys` | Hasil survei rumah dan keputusan akhir. |

Hubungan antartabel:

- Satu pengguna memiliki nol atau satu profil siswa.
- Satu siswa dapat memiliki banyak pengajuan.
- Satu pengajuan memiliki nol atau satu hasil penilaian.
- Satu pengajuan memiliki nol atau satu hasil survei.
- Satu asesor dapat menangani banyak survei.

## 11. Asumsi Proses Bisnis

- Setiap siswa memiliki akun dan profil terdaftar.
- Siswa hanya dapat memiliki satu pengajuan aktif dalam satu waktu.
- Pengajuan dapat diperbaiki ketika berstatus `revision`.
- SKTM merupakan persyaratan administrasi dan diperiksa secara manual oleh operator.
- Penilaian awal dilakukan setelah verifikasi dokumen.
- Skor di bawah 70 tidak otomatis menyebabkan penolakan.
- Asesor dapat memberikan rekomendasi survei setelah tinjauan tambahan.
- Keputusan akhir didasarkan pada hasil survei, bukan hanya skor otomatis.
- Seluruh data demonstrasi merupakan data sintetis.

## 12. Panduan Instalasi

### Persyaratan Sistem

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Node.js 20 atau lebih baru yang kompatibel dengan versi Vite proyek.
- NPM.
- Git.

### 1. Salin Repositori

```bash
git clone <repository-url>
cd eduassist
```

### 2. Pasang Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan

Windows (Command Prompt):

```bat
copy .env.example .env
```

Linux atau macOS:

```bash
cp .env.example .env
```

Buat kunci aplikasi:

```bash
php artisan key:generate
```

Buat basis data MySQL bernama `eduassist`, kemudian sesuaikan konfigurasi `.env` dengan lingkungan lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eduassist
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migrasi dan Seeder

```bash
php artisan migrate --seed
```

### 5. Kompilasi Aset Antarmuka

```bash
npm run build
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Akses aplikasi melalui http://127.0.0.1:8000.

## 13. Akun Demonstrasi

| Peran | Email | Kata sandi |
|---|---|---|
| Siswa | student@example.com | password |
| Siswa 1–10 | student1@example.com hingga student10@example.com | password |
| Operator | operator@example.com | password |
| Asesor | assessor@example.com | password |

Kredensial tersebut hanya untuk demonstrasi lokal. Akun siswa tambahan dapat dibuat melalui `php artisan db:seed --class=StudentSeeder` apabila belum tersedia.

## 14. Data Contoh

Seeder menyediakan:

- Tiga akun demonstrasi utama.
- Sepuluh akun siswa tambahan untuk simulasi pengajuan.
- 1.000 profil dan akun siswa sintetis melalui ApplicationSeeder.
- 1.000 pengajuan bantuan sintetis melalui ApplicationSeeder.
- Hasil penilaian otomatis untuk sebagian pengajuan.
- Dokumen pendukung simulasi.

Tidak ada informasi pribadi siswa sebenarnya yang digunakan dalam data contoh.

## 15. Keterbatasan Solusi

- Bobot dan batas skor bersifat ilustratif dan belum divalidasi pihak sekolah.
- Keaslian dokumen belum diverifikasi melalui layanan eksternal.
- Akun siswa disediakan melalui seeder untuk demonstrasi.
- Sistem belum mendukung periode bantuan atau tahun ajaran.
- Progres pengajuan berdasarkan status terkini, bukan riwayat audit lengkap.
- Penjadwalan survei, notifikasi, dan pemetaan geografis belum tersedia.
- Keputusan akhir dicatat asesor tanpa peran persetujuan sekolah yang terpisah.
- Antarmuka membutuhkan internet untuk aset berbasis CDN.
- Aplikasi merupakan prototipe fungsional, belum siap untuk lingkungan produksi.

## 16. Potensi Pengembangan

- Pengaturan kriteria, bobot, dan batas skor secara dinamis.
- Pengelolaan tahun ajaran dan periode bantuan.
- Pengelolaan akun dan data induk siswa.
- Impor dan ekspor Excel.
- Riwayat audit pengajuan yang terperinci.
- Notifikasi melalui email dan aplikasi.
- Alur persetujuan pihak sekolah secara terpisah.
- Penjadwalan survei dan pengelolaan lokasi.
- Pengujian otomatis dan penerapan CI/CD.
- Penguatan keamanan dan pemasangan pada lingkungan produksi.

## 17. Kesimpulan

EduAssist menyediakan solusi terpusat untuk menyederhanakan administrasi bantuan pendidikan dan penilaian awal siswa. Dengan menggabungkan pengelolaan data terstruktur, verifikasi dokumen, penilaian otomatis, dan keputusan manusia, aplikasi ini bertujuan meningkatkan efisiensi administrasi, mengurangi kesalahan penginputan, serta menghasilkan rekomendasi awal yang lebih konsisten.

Solusi ini mengutamakan kesederhanaan, kemudahan pemeliharaan, integritas data, dan kemudahan penggunaan sesuai ruang lingkup pengembangan.

## 18. Tampilan Aplikasi

### Halaman Masuk

![Halaman Masuk](docs/screenshots/login.png)

### Dasbor

![Dasbor](docs/screenshots/dashboard.png)
