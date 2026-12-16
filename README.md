# EduAssist — Education Assistance Management System

EduAssist merupakan aplikasi berbasis web untuk membantu sekolah dalam mengelola pengajuan bantuan biaya pendidikan, verifikasi dokumen, penilaian awal, serta pencatatan hasil survei siswa secara terintegrasi.

Aplikasi ini dikembangkan sebagai solusi Software Engineer Take Home Test.

## 1. Problem Understanding

Proses pengajuan bantuan pendidikan yang dilakukan secara manual memiliki beberapa permasalahan:

- Pengumpulan data dan dokumen siswa belum terintegrasi.
- Operator harus memasukkan data siswa secara manual ke Microsoft Excel.
- Risiko kesalahan dan duplikasi penginputan data.
- Penilaian awal membutuhkan waktu dan tenaga yang besar.
- Potensi inkonsistensi dalam menentukan prioritas siswa.
- Sulit memantau perkembangan status pengajuan.

Dengan jumlah siswa lebih dari 1.000 orang, diperlukan sistem yang dapat menyederhanakan proses administrasi dan membantu asesor melakukan penilaian awal secara konsisten.

## 2. Proposed Solution

EduAssist menyediakan sistem terpusat yang memungkinkan siswa, operator, dan asesor menjalankan proses pengajuan bantuan pendidikan melalui satu aplikasi.

Sistem mengotomasi penilaian awal menggunakan metode weighted scoring berdasarkan kondisi ekonomi keluarga siswa.

Hasil penilaian digunakan sebagai rekomendasi awal untuk membantu asesor menentukan prioritas survei rumah, bukan sebagai keputusan mutlak penerimaan bantuan.

## 3. Main Features

- Authentication and Role-Based Access Control.
- Student assistance application.
- Private supporting document upload.
- Document verification.
- Application revision and resubmission.
- Duplicate active application prevention.
- Automated eligibility scoring.
- Student assessment ranking.
- Home survey management.
- Final eligibility decision.
- Dashboard statistics.
- Application progress tracking.
- Search, filtering, and pagination.
- Synthetic data seeding.

## 4. User Roles

| Role | Responsibility |
|---|---|
| Student | Membuat pengajuan, mengunggah dokumen, memperbaiki pengajuan, dan memantau status. |
| Operator | Memeriksa data dan dokumen serta melakukan verifikasi atau meminta perbaikan. |
| Assessor | Meninjau hasil penilaian, menentukan prioritas survei, dan mencatat keputusan akhir berdasarkan hasil survei. |

## 5. Business Workflow

1. Siswa login ke aplikasi.
2. Siswa mengisi informasi ekonomi keluarga dan mengunggah SKTM.
3. Operator memeriksa data dan dokumen pengajuan.
4. Apabila dokumen belum sesuai, operator memberikan catatan perbaikan.
5. Siswa memperbaiki dan mengirim ulang pengajuan.
6. Setelah dokumen diverifikasi, sistem menghitung skor secara otomatis.
7. Sistem menghasilkan rekomendasi awal berdasarkan skor.
8. Asesor meninjau hasil penilaian dan menentukan kandidat survei rumah.
9. Asesor mencatat hasil survei dan keputusan akhir.
10. Siswa dapat melihat status akhir pengajuannya.

## 6. Assessment Method

Sistem menggunakan metode Weighted Scoring dengan empat kriteria penilaian.

| Criteria | Weight |
|---|---:|
| Parent Income | 40% |
| Number of Dependents | 25% |
| Parent Employment | 20% |
| Housing Status | 15% |
| Total | 100% |

Formula:

Total Score = (Income Score × 0.40) + (Dependents Score × 0.25) + (Employment Score × 0.20) + (Housing Score × 0.15)

### Parent Income

| Monthly Income | Score |
|---|---:|
| ≤ Rp1.000.000 | 100 |
| > Rp1.000.000 – Rp2.000.000 | 80 |
| > Rp2.000.000 – Rp3.000.000 | 60 |
| > Rp3.000.000 – Rp4.000.000 | 40 |
| > Rp4.000.000 | 20 |

### Number of Dependents

| Dependents | Score |
|---|---:|
| 1 | 20 |
| 2 | 40 |
| 3 | 60 |
| 4 | 80 |
| 5 or more | 100 |

### Parent Employment

| Employment | Score |
|---|---:|
| Unemployed | 100 |
| Irregular Worker | 80 |
| Self-employed | 60 |
| Permanent Employee | 40 |

### Housing Status

| Housing | Score |
|---|---:|
| Shared Housing | 100 |
| Rented Housing | 80 |
| Owned Housing | 40 |

### Recommendation Rules

| Total Score | Recommendation |
|---|---|
| ≥ 70 | Recommended for home survey |
| Below 70 | Requires further assessor review |

### Calculation Example

Seorang siswa memiliki kondisi ekonomi sebagai berikut:

- Penghasilan orang tua: Rp1.000.000.
- Jumlah tanggungan: 4 orang.
- Pekerjaan orang tua: pekerja tidak tetap.
- Status rumah: kontrak atau sewa.

Calculation:

- Income: 100 × 0.40 = 40
- Dependents: 80 × 0.25 = 20
- Employment: 80 × 0.20 = 16
- Housing: 80 × 0.15 = 12

Total Score = 88

Recommendation: Recommended for Home Survey.

Bobot, kategori nilai, dan batas skor merupakan asumsi untuk kebutuhan demonstrasi. Parameter tersebut perlu divalidasi oleh pihak sekolah sebelum digunakan dalam operasional sebenarnya.

## 7. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Application framework |
| MySQL | Relational database |
| Laravel Breeze | Authentication |
| Blade Template | Server-side rendering |
| Bootstrap 5 | User interface |
| Bootstrap Icons | Interface icons |
| JavaScript | Client-side interaction |
| Composer | PHP dependency management |
| Vite | Frontend asset management |
| Git | Version control |

## 8. Application Architecture

Aplikasi menggunakan pendekatan modular monolith berbasis MVC dengan pemisahan business logic pada Service Layer.

Request Flow:

Client → Route → Middleware → Form Request → Controller → Service / Eloquent Model → Database

### Project Structure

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

## 9. Technical Decisions

### Laravel and Modular Monolith

Laravel dipilih karena menyediakan authentication, routing, validation, ORM, migration, dan file storage dalam satu framework.

Pendekatan monolith digunakan untuk mengurangi kompleksitas pengembangan dan deployment sesuai kebutuhan serta batas waktu take home test.

### Service Layer

Business logic penilaian dipisahkan ke AssessmentService agar tidak bercampur dengan controller serta lebih mudah dipelihara dan dikembangkan.

### Relational Database

MySQL digunakan karena data siswa, pengajuan, penilaian, dan survei memiliki hubungan yang terstruktur.

Foreign key dan unique constraint digunakan untuk menjaga integritas hubungan data.

### Role-Based Access Control

Middleware digunakan untuk membatasi akses berdasarkan role pengguna.

Pemeriksaan kepemilikan pengajuan juga diterapkan agar siswa tidak dapat mengakses pengajuan siswa lain.

### Database Transaction

Database transaction digunakan pada proses yang melibatkan beberapa perubahan data, seperti verifikasi, penilaian, dan penyimpanan hasil survei.

Tujuannya adalah menjaga konsistensi data ketika terjadi kegagalan proses.

### Duplicate Prevention

Sistem membatasi satu pengajuan aktif untuk setiap siswa.

Pessimistic locking menggunakan lockForUpdate diterapkan pada proses pembuatan pengajuan untuk mencegah race condition akibat request yang berjalan secara bersamaan melalui alur tersebut.

### Private Document Storage

Dokumen SKTM disimpan pada private local storage dan hanya dapat diakses melalui endpoint yang memiliki pemeriksaan authorization.

### Pagination and Eager Loading

Pagination digunakan untuk membatasi jumlah data yang ditampilkan dalam satu halaman.

Eager loading digunakan untuk mengurangi potensi N+1 query ketika mengambil data relasi.

### Reusable Blade Components

Komponen Blade digunakan untuk mengurangi duplikasi kode antarmuka, seperti status badge, timeline pengajuan, dan form pengajuan.

## 10. Database Design

```mermaid
erDiagram
    USERS ||--o| STUDENTS : has
    STUDENTS ||--o{ APPLICATIONS : submits
    APPLICATIONS ||--o| ASSESSMENTS : receives
    APPLICATIONS ||--o| SURVEYS : requires
    USERS ||--o{ SURVEYS : conducts

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role
    }

    STUDENTS {
        bigint id PK
        bigint user_id FK
        string nis UK
        string class_name
    }

    APPLICATIONS {
        bigint id PK
        bigint student_id FK
        bigint parent_income
        int dependents
        enum parent_job
        enum house_status
        string sktm_path
        enum status
        text revision_note
    }

    ASSESSMENTS {
        bigint id PK
        bigint application_id FK
        json score_details
        decimal total_score
        enum recommendation
        datetime assessed_at
    }

    SURVEYS {
        bigint id PK
        bigint application_id FK
        bigint assessor_id FK
        date survey_date
        text notes
        enum decision
    }
```
Database terdiri dari lima tabel utama:

| Table | Description |
|---|---|
| users | Informasi akun dan role pengguna. |
| students | Informasi profil siswa. |
| applications | Informasi pengajuan bantuan pendidikan. |
| assessments | Hasil perhitungan penilaian awal. |
| surveys | Hasil survei rumah dan keputusan akhir. |

Relationships:

- User has zero or one Student.
- Student has many Applications.
- Application has zero or one Assessment.
- Application has zero or one Survey.
- Assessor has many Surveys.

## 11. Business Assumptions

- Setiap siswa memiliki akun dan profil yang telah terdaftar.
- Siswa hanya dapat memiliki satu pengajuan aktif dalam satu waktu.
- Pengajuan dapat diperbaiki apabila operator memberikan status revision.
- Dokumen SKTM merupakan persyaratan administrasi.
- Dokumen diperiksa secara manual oleh operator.
- Penilaian awal dilakukan setelah dokumen diverifikasi.
- Skor di bawah 70 tidak otomatis menyebabkan penolakan.
- Asesor dapat memberikan rekomendasi survei setelah melakukan tinjauan tambahan.
- Keputusan akhir ditentukan berdasarkan hasil survei, bukan hanya skor otomatis.
- Seluruh data demonstrasi menggunakan data sintetis.

## 12. Installation Guide

### Prerequisites

- PHP 8.2 or higher.
- Composer.
- MySQL or MariaDB.
- Node.js 20 or higher.
- NPM.
- Git.

### Clone Repository

    git clone <repository-url>
    cd eduassist

### Install Dependencies

    composer install
    npm install

### Environment Configuration

For Windows:

    copy .env.example .env

For Linux or macOS:

    cp .env.example .env

Generate application key:

    php artisan key:generate

Create a MySQL database named eduassist.

Configure the database connection in the .env file:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=eduassist
    DB_USERNAME=root
    DB_PASSWORD=

Adjust the database credentials according to the local environment.

### Migration and Sample Data

    php artisan migrate --seed

### Build Frontend Assets

    npm run build

### Run Application

    php artisan serve

Access the application at:

http://127.0.0.1:8000

## 13. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Student | student@example.com | password |
| Operator | operator@example.com | password |
| Assessor | assessor@example.com | password |

These credentials are intended for local demonstration only.

## 14. Sample Data

The application provides seeders containing:

- Three dedicated demonstration accounts.
- 1,000 synthetic student profiles and accounts.
- 1,000 synthetic assistance applications.
- Automatically generated assessment results for a subset of applications.
- Simulated supporting documents.

No real student personal information is used in the sample dataset.

## 15. Limitations

- Assessment weights and thresholds are illustrative and have not been validated by the school.
- Document authenticity is not verified through external services.
- Student accounts are provisioned through seeders for demonstration.
- The application does not yet support assistance periods or academic years.
- Application progress is based on the current status rather than a complete audit history.
- Survey scheduling, notifications, and geographical mapping are not implemented.
- Final decisions are recorded by the assessor without a separate school approval role.
- The user interface requires internet access for CDN-based assets.
- The application is designed as a functional prototype, not a production-ready system.

## 16. Future Improvements

- Configurable assessment criteria, weights, and thresholds.
- Academic year and assistance period management.
- Student account and master data management.
- Excel import and export.
- Detailed application audit logs.
- Email and in-app notifications.
- Separate school approval workflow.
- Survey scheduling and location management.
- Automated testing and CI/CD pipeline.
- Production security hardening and deployment.

## 17. Conclusion

EduAssist provides a centralized solution for simplifying educational assistance administration and initial student assessment.

By combining structured data management, document verification, automated scoring, and human decision-making, the application aims to improve administrative efficiency, reduce input errors, and provide more consistent preliminary recommendations.

The solution prioritizes simplicity, maintainability, data integrity, and usability within the given development scope.

## Application Screenshots

### Login
![Login](docs/screenshots/login.png)

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)
