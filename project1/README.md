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
![Halaman Utama 1](../images/P1_Dasboard1.png)
![Halaman Utama 2](../images/P1_Dashboard2.png)

### Halaman Detail Informasi
![Detail 1](../images/P1_DetailHal1.png)
![Detail 2](../images/P1_DetailHal2.png)
![Detail 3](../images/P1_DetailHal3.png)

### Halaman Login
![Login](../images/P1_Login.png)

### Halaman Registrasi
![Registrasi](../images/P1_Register.png)

### Halaman Menu Utama
![Menu Utama](../images/P1_MainMenu.png)
