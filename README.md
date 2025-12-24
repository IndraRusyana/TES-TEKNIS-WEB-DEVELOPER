<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## About Project

Aplikasi RESTful API sederhana untuk mengelola data kepegawaian (Pegawai, Jabatan, SKPD, Unit Kerja). Project ini dibuat untuk memenuhi persyaratan **Tes Teknis Web Developer (PHP + Laravel)**.

**Teknologi:**
* **Framework:** Laravel 11 / 12
* **Language:** PHP 8.x
* **Database:** MySQL / MariaDB

---

## 🚀 Cara Menjalankan Project (Installation)

Ikuti langkah berikut untuk menjalankan aplikasi di local machine Anda:

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/username-anda/repo-anda.git](https://github.com/username-anda/repo-anda.git)
    cd nama-folder
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Setup Environment**
    Salin file `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan sesuaikan konfigurasi database:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_kepegawaian
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Key & Migrate**
    Pastikan database `db_kepegawaian` sudah dibuat di MySQL, lalu jalankan:
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

5.  **Jalankan Server**
    ```bash
    php artisan serve
    ```
    Aplikasi dapat diakses di: `http://localhost:8000`

---

## 📖 API Documentation (Dokumentasi Teknis)

### 🔐 Authentication & Headers
API ini menggunakan **Static Bearer Token**. Setiap request ke endpoint API **WAJIB** menyertakan header berikut:

| Key | Value | Deskripsi |
| :--- | :--- | :--- |
| `Authorization` | `Bearer testtoken123` | Token otentikasi statis |
| `Accept` | `application/json` | Memastikan response error dalam format JSON |

### 📡 Daftar Endpoint API

Base URL: `http://localhost:8000/api`

#### 1. Pegawai (Utama)
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/pegawai` | Menampilkan semua data pegawai (beserta relasi) |
| `POST` | `/pegawai` | Menambahkan data pegawai baru |
| `GET` | `/pegawai/{id}` | Menampilkan detail pegawai berdasarkan ID |
| `PUT` | `/pegawai/{id}` | Mengupdate data pegawai |
| `DELETE` | `/pegawai/{id}` | Menghapus data pegawai |

*Catatan: Endpoint GET `/pegawai` mendukung filtering param: `?skpd_id=1` atau `?jabatan_id=2`*

#### 2. Master Data
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/jabatan` | List semua jabatan |
| `POST` | `/jabatan` | Tambah jabatan baru |
| `GET` | `/skpd` | List semua SKPD |
| `POST` | `/skpd` | Tambah SKPD baru |
| `GET` | `/unit-kerja` | List semua Unit Kerja |
| `POST` | `/unit-kerja` | Tambah Unit Kerja baru |
*(Endpoint master data juga mendukung `PUT` dan `DELETE` sesuai ID)*

---

### 📝 Contoh Request & Response

#### 1. Create Pegawai (POST)
**Endpoint:** `/api/pegawai`

**Body (JSON):**
```json
{
    "nip": "199001012022011001",
    "nama_lengkap": "Budi Santoso",
    "jenis_kelamin": "Laki-laki",
    "jabatan_id": 1,
    "skpd_id": 1,
    "unit_kerja_id": 1,
    "nama_golongan": "III/a",
    "nama_pangkat": "Penata Muda",
    "alamat_lengkap": "Jl. Merdeka No. 45, Jakarta"
}

### 📝 Contoh Response JSON (Sukses)

{
    "status": true,
    "message": "Pegawai berhasil ditambahkan",
    "data": {
        "nip": "199001012022011001",
        "nama_lengkap": "Budi Santoso",
        "jenis_kelamin": "Laki-laki",
        "jabatan_id": 1,
        "skpd_id": 1,
        "unit_kerja_id": 1,
        "updated_at": "2023-12-23T10:00:00.000000Z",
        "created_at": "2023-12-23T10:00:00.000000Z",
        "id": 5
    }
}

❌ Contoh Response JSON (Error)
Validasi Gagal (422 Unprocessable Entity):

{
    "status": false,
    "message": "The nip has already been taken."
}

Token Salah / Tidak Ada (401 Unauthorized):

{
    "status": false,
    "message": "Unauthorized"
}