# Project 2 - CRUD API Rideventure (PHP Native + MySQL)

CRUD API untuk data touring (sesuai data dummy `project1/js/data.js`).

## Cara Menjalankan
1. Nyalakan MySQL (XAMPP/Laragon), lalu import `database.sql` (phpMyAdmin → Import).
2. Sesuaikan kredensial di `api/config.php` bila perlu (default: user `root`, password kosong).
3. Jalankan server dari folder `project2`:
   ```
   php -S localhost:8000 router.php
   ```
   (atau taruh folder di `htdocs` XAMPP / `www` Laragon, URL rapi via `.htaccess`)
4. Uji dengan Postman / Bruno ke `http://localhost:8000/api/touring`.

## Endpoint
| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/touring` | Ambil semua data |
| GET | `/api/touring/{id}` | Ambil satu data |
| POST | `/api/touring` | Tambah data (JSON body) |
| PUT | `/api/touring/{id}` | Ubah data (boleh sebagian field) |
| DELETE | `/api/touring/{id}` | Hapus data |

Contoh body POST:
```json
{
  "title": "Tes Touring",
  "meeting_point": "Bandung",
  "destination": "Lembang",
  "route": "Bandung - Lembang",
  "event_date": "2027-07-01",
  "price": 50000,
  "description": "Deskripsi touring",
  "image": "https://example.com/gambar.jpg",
  "status": "upcoming"
}
```

## Hasil Uji (Postman / Bruno)

### GET - Semua Data
`GET /api/touring`

![GET all](../images/P2_GETall.png)

### GET - Berdasarkan ID
`GET /api/touring/{id}`

![GET by id](../images/P2_GETbyId.png)

### POST - Tambah Data
`POST /api/touring`

Sebelum:

![POST before](../images/P2_POSTbefore.png)

Sesudah:

![POST after](../images/P2_POSTafter.png)

### PUT - Ubah Data
`PUT /api/touring/{id}`

![PUT](../images/P2_PUT.png)

### DELETE - Hapus Data
`DELETE /api/touring/{id}`

![DELETE](../images/P2_DEL.png)
