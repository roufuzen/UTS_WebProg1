# Rideventure - Project 1 (Website Company Profile)

Website company profile bertema **Touring Motor** untuk perusahaan fiktif **Rideventure**,
dibuat menggunakan HTML, CSS (Bootstrap 5), dan JavaScript murni (vanilla JS).

## Struktur Halaman
1. `index.html` — Halaman Utama (daftar informasi/paket touring)
2. `detail.html` — Halaman Detail Informasi (muncul saat memilih salah satu paket di Halaman Utama)
3. `login.html` — Halaman Login (validasi menggunakan struktur percabangan `if`)
4. `registrasi.html` — Halaman Registrasi
5. `menu.html` — Halaman Menu Utama (tampil setelah berhasil login)

## Struktur Folder
```
rideventure/
├── index.html
├── detail.html
├── login.html
├── registrasi.html
├── menu.html
├── css/
│   └── style.css
├── js/
│   └── data.js
└── README.md
```

## Cara Menjalankan
1. Extract/clone folder project.
2. Buka `index.html` langsung di browser, atau jalankan lewat Live Server (VS Code) / web server lokal.
3. Untuk mencoba login, gunakan akun demo:
   - Username: `rider`
   - Password: `touring123`

## Fitur
- Desain tema touring (warna oranye-rust khas adventure) dengan Bootstrap 5.
- Halaman Detail Informasi diisi otomatis berdasarkan data yang dipilih dari Halaman Utama (`data.js`).
- Validasi login menggunakan **struktur percabangan if-else bersarang**.
- Validasi registrasi (cek kolom kosong & konfirmasi password).
- Footer dengan format `@Copyright by 24552011258 Abdurrouf Faiz Al Farisyi TIF RP 24 E CNS` pada seluruh halaman.
- Proteksi halaman Menu Utama: otomatis redirect ke Login jika belum login.

## Screenshot

### Halaman Utama
<!-- screenshot-utama: tempel screenshot halaman utama di sini -->

### Halaman Detail Informasi
<!-- screenshot-detail: tempel screenshot halaman detail di sini -->

### Halaman Login
<!-- screenshot-login: tempel screenshot halaman login di sini -->

### Halaman Registrasi
<!-- screenshot-registrasi: tempel screenshot halaman registrasi di sini -->

### Halaman Menu Utama
<!-- screenshot-menu: tempel screenshot halaman menu utama setelah login di sini -->

---
@Copyright by 24552011258 Abdurrouf Faiz Al Farisyi TIF RP 24 E CNS
