# Rideventure

Repository tugas **UTS** yang berisi dua project: **Project 1** (website company profile) dan **Project 2** (CRUD API). Keduanya mengangkat tema perusahaan fiktif **Rideventure**, penyelenggara event touring motor di Indonesia.

---

## Identitas Mahasiswa

| | |
|---|---|
| **Nama** | Abdurrouf Faiz Al Farisyi |
| **NIM** | 24552011258 |
| **Kelas** | TIF RP 24 E CNS |
| **Mata Kuliah** | [isi nama mata kuliah] |
| **Dosen Pengampu** | [isi nama dosen] |

---

## Daftar Isi

- [Gambaran Umum](#gambaran-umum)
- [Project 1 - Website Company Profile](#project-1---website-company-profile)
- [Project 2 - CRUD API](#project-2---crud-api)
- [Struktur Repository](#struktur-repository)
- [Cara Menjalankan](#cara-menjalankan)
- [Hubungan Project 1 dan Project 2](#hubungan-project-1-dan-project-2)

---

## Gambaran Umum

| Project | Deskripsi | Teknologi | Dokumentasi |
|---|---|---|---|
| **Project 1** | Website company profile dengan 5 halaman | HTML, CSS (Bootstrap 5), JavaScript | [README Project 1](project1/README.md) |
| **Project 2** | CRUD API data touring, diuji dengan Postman / Bruno | PHP Native, MySQL | [README Project 2](project2/README.md) |

Screenshot hasil kedua project ada di README masing-masing.

---

## Project 1 - Website Company Profile

Website company profile Rideventure yang terdiri dari:

1. **Halaman Utama**: profil perusahaan dan daftar paket touring.
2. **Halaman Detail Informasi**: tampil saat salah satu paket dipilih di Halaman Utama.
3. **Halaman Login**: validasi memakai struktur percabangan `if` di JavaScript.
4. **Halaman Registrasi**: validasi kolom kosong dan konfirmasi password.
5. **Halaman Menu Utama**: hanya bisa dibuka setelah berhasil login.

Footer di semua halaman memakai format `@Copyright by NPM_NAMA MAHASISWA KELAS`.

**Akun demo untuk login:**

| Username | Password |
|---|---|
| `rider` | `touring123` |

Detail lengkap: [project1/README.md](project1/README.md)

---

## Project 2 - CRUD API

API untuk mengelola data touring (sesuai data dummy Project 1), dibuat dengan PHP native dan database MySQL.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/touring` | Ambil semua data |
| GET | `/api/touring/{id}` | Ambil satu data berdasarkan ID |
| POST | `/api/touring` | Tambah data baru |
| PUT | `/api/touring/{id}` | Ubah data |
| DELETE | `/api/touring/{id}` | Hapus data |

Hasil uji (screenshot Postman / Bruno) dan contoh request ada di: [project2/README.md](project2/README.md)

---

## Struktur Repository

```
.
├── images/              (screenshot Project 1 dan Project 2)
├── project1/            (website company profile)
│   ├── index.html
│   ├── detail.html
│   ├── login.html
│   ├── registrasi.html
│   ├── menu.html
│   ├── css/
│   ├── js/
│   └── README.md
├── project2/            (CRUD API)
│   ├── api/
│   ├── database.sql
│   ├── router.php
│   └── README.md
└── README.md
```

---

## Cara Menjalankan

### Prasyarat
- Laragon atau XAMPP (sudah termasuk PHP dan MySQL)
- Browser (Chrome, Edge, atau sejenisnya)
- Postman atau Bruno (untuk menguji API)

### Langkah-langkah

**1. Siapkan database (Project 2)**
1. Nyalakan MySQL lewat Laragon atau XAMPP.
2. Buka HeidiSQL atau phpMyAdmin, lalu import file `project2/database.sql`.
3. Database `rideventure` dengan tabel `touring` akan terbentuk, berisi 5 data awal.

**2. Jalankan API (Project 2)**
1. Buka terminal di folder `project2`.
2. Jalankan:
   ```
   php -S localhost:8000 router.php
   ```
3. Cek di browser: `http://localhost:8000/api/touring` (harus muncul data JSON).

**3. Buka website (Project 1)**
1. Buka file `project1/index.html` di browser, atau pakai Live Server di VS Code.
2. Untuk masuk ke Menu Utama, login dengan akun demo di atas.

---

## Hubungan Project 1 dan Project 2

Halaman Utama, Detail, dan Menu Utama di Project 1 mengambil data dari API Project 2 (`http://localhost:8000/api/touring`). Artinya data yang ditambah, diubah, atau dihapus lewat API ikut berubah di website.

Jika API tidak menyala, website otomatis memakai data dummy di `project1/js/data.js`, sehingga Project 1 tetap bisa dibuka sendiri.

---

@Copyright by 24552011258 Abdurrouf Faiz Al Farisyi TIF RP 24 E CNS
