# Student Task Tracker

> **Tugas Akhir Semester 2 — Pemrograman Web Lanjut**

Aplikasi web manajemen tugas mahasiswa yang dibangun menggunakan **Laravel 11**. Aplikasi ini memungkinkan pengguna untuk melakukan autentikasi, mengelola tugas kuliah (CRUD), serta memfilter tugas berdasarkan status pengerjaan.

---

## Daftar Isi

- [Project Overview](#project-overview)
- [Tech Stack](#tech-stack)
- [Fitur Utama](#fitur-utama)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Instalasi](#instalasi)
- [Struktur Proyek](#struktur-proyek)
- [Arsitektur MVC](#arsitektur-mvc)
- [Database Schema](#database-schema)
- [Penjelasan Kode](#penjelasan-kode)

---

## Project Overview

**Student Task Tracker** adalah aplikasi web yang dirancang sebagai alat bantu manajemen tugas bagi mahasiswa. Aplikasi ini menyediakan fitur autentikasi pengguna agar setiap mahasiswa hanya dapat mengelola tugasnya sendiri. Pengguna dapat menambahkan tugas baru, mengubah informasi tugas, menandai tugas sebagai selesai, menghapus tugas, serta memfilter daftar tugas berdasarkan status.

---

## Tech Stack

| Komponen      | Teknologi      |
| ------------- | -------------- |
| Backend       | Laravel 11     |
| Frontend      | Bootstrap 5    |
| Database      | MySQL          |
| Autentikasi   | Laravel Breeze |
| Asset Bundler | Vite           |

---

## Fitur Utama

### 1. Sistem Login & Register

Menggunakan **Laravel Breeze** untuk autentikasi pengguna. Pengguna harus melakukan login terlebih dahulu sebelum mengakses halaman utama aplikasi.

### 2. CRUD Tugas

Pengguna dapat melakukan operasi CRUD (Create, Read, Update, Delete) pada data tugas, meliputi:

| Field      | Keterangan                             |
| ---------- | -------------------------------------- |
| `title`    | Judul tugas                            |
| `subject`  | Mata kuliah                            |
| `deadline` | Batas waktu pengerjaan                 |
| `status`   | Status: "Belum Selesai" atau "Selesai" |

### 3. Filter Status Tugas

Tombol filter pada halaman daftar tugas memungkinkan pengguna memfilter tugas berdasarkan status:

- **Semua Status** — menampilkan seluruh tugas
- **Belum Selesai** — hanya tugas yang belum dikerjakan
- **Selesai** — hanya tugas yang sudah selesai

### 4. UI Responsif

Tampilan menggunakan **Bootstrap 5** dengan komponen cards, tables, badges, dan form elements yang responsif.

---

## Tampilan Aplikasi

### Halaman Login

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125720.png" width="700" alt="Halaman Login">
</p>

### Halaman Register

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125811.png" width="700" alt="Halaman Register">
</p>

### Dashboard

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125819.png" width="700" alt="Dashboard">
</p>

### Daftar Tugas & Form Tambah

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125831.png" width="700" alt="Daftar Tugas">
</p>

### Form Edit Tugas

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125842.png" width="700" alt="Form Edit Tugas">
</p>

### Filter Status Tugas

<p align="center">
  <img src="public/build/assets/images/Screenshot 2026-07-16 125853.png" width="700" alt="Filter Status Tugas">
</p>

---

## Instalasi

### Prasyarat

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL

### Langkah Instalasi (WSL / Linux)

```bash
# 1. Clone repository
git clone https://github.com/username/student-task-tracker.git
cd student-task-tracker

# 2. Install dependency PHP
composer install

# 3. Install dependency JavaScript
npm install

# 4. Setup environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Konfigurasi database di file .env
```

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_task_tracker
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 7. Jalankan migrasi database
php artisan migrate

# 8. Jalankan Vite dev server
npm run dev

# 9. Jalankan development server
php artisan serve
```

Aplikasi dapat diakses di **http://127.0.0.1:8000**

---

## Struktur Proyek

```
student-task-tracker/
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php
│   └── Models/
│       └── Task.php
├── database/
│   └── migrations/
│       └── 2026_07_15_174433_create_tasks_table.php
├── resources/
│   └── views/
│       └── tasks/
│           ├── index.blade.php
│           └── edit.blade.php
├── routes/
│   ├── web.php
│   └── auth.php
└── public/
    └── build/assets/images/
        └── (screenshot documentation)
```

---

## Arsitektur MVC

Aplikasi ini dibangun menggunakan pola arsitektur **MVC (Model-View-Controller)**:

### Model — `app/Models/Task.php`

Mendefinisikan struktur data tugas dan query scope untuk filtering:

```php
class Task extends Model
{
    protected $fillable = ['title', 'subject', 'description', 'deadline', 'status'];

    public function scopeFilterStatus($query, ?string $status)
    {
        if ($status && in_array($status, ['Belum Selesai', 'Selesai'])) {
            return $query->where('status', $status);
        }
        return $query;
    }
}
```

### Controller — `app/Http/Controllers/TaskController.php`

Menangani request HTTP, menjalankan validasi, dan berinteraksi dengan Model:

```php
public function index(Request $request)
{
    $status = $request->input('status');
    $tasks = Task::filterStatus($status)->latest()->get();
    return view('tasks.index', compact('tasks', 'status'));
}
```

### View — `resources/views/tasks/index.blade.php`

Template Blade yang menampilkan UI dengan komponen Bootstrap 5 (cards, tables, badges, dropdown filter).

### Route — `routes/web.php`

```php
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);
});
```

Menggunakan `Route::resource()` untuk mendaftarkan seluruh endpoint CRUD secara otomatis.

---

## Database Schema

Tabel **tasks** dibuat menggunakan Laravel Migration:

| Kolom         | Tipe      | Keterangan                  |
| ------------- | --------- | --------------------------- |
| `id`          | bigint    | Primary key, auto-increment |
| `title`       | string    | Judul tugas (wajib)         |
| `subject`     | string    | Mata kuliah (wajib)         |
| `description` | text      | Deskripsi tugas (opsional)  |
| `deadline`    | date      | Batas waktu (wajib)         |
| `status`      | enum      | "Belum Selesai" / "Selesai" |
| `created_at`  | timestamp | Waktu pembuatan otomatis    |
| `updated_at`  | timestamp | Waktu pembaruan otomatis    |

---

## Penjelasan Kode

### Query Scope `filterStatus()`

Digunakan untuk memfilter data tugas berdasarkan parameter status yang dikirimkan dari form dropdown. Jika parameter kosong, seluruh data ditampilkan tanpa filter.

### Dropdown Filter pada View

Form dropdown menggunakan method `GET` dan mengirimkan parameter `status` ke route index. JavaScript `onchange="this.form.submit()"` digunakan untuk auto-submit saat pengguna memilih opsi.

### Validasi Input

Controller melakukan validasi pada field `title`, `subject`, dan `deadline` menggunakan `$request->validate()` sebelum menyimpan atau memperbarui data.

---

## License

MIT
