# LMS EVENT 🚀

LMS Event adalah sebuah platform website berbasis Laravel yang digunakan untuk manajemen pendaftaran event, seminar, dan pelatihan. Sistem ini mendukung berbagai jenis pendaftar (Mahasiswa, Dosen, Karyawan, Umum) dengan field pendataan yang dinamis, serta dilengkapi integrasi pembayaran Midtrans dan pembuatan Sertifikat/QR Code otomatis.

---

## 🌟 Fitur Utama

### 🧑‍💻 Fitur Pengguna (Pendaftar)
- **Registrasi Akun Dinamis**:
  - Pendaftaran dengan kategori spesifik:
    - **Mahasiswa**: Wajib isi NPM & Asal Universitas.
    - **Dosen**: Wajib isi NIN & Asal Universitas.
    - **Karyawan**: Wajib isi NIK & Tempat Kerja.
    - **Umum**: Wajib isi NIK KTP (16 digit).
- **Dashboard Peserta**: 
  - Tampilan sapaan waktu otomatis (Pagi/Siang/Sore/Malam).
  - Melacak status pendaftaran event (Berhasil, Menunggu, dll).
  - Mengunduh E-Certificate.
- **Pembayaran Otomatis**: Integrasi Midtrans (QRIS, GoPay, Bank Transfer) untuk memproses pembayaran langsung di website.
- **E-Ticket & QR Code**: Tiket dan QR Code di-generate otomatis setelah pembayaran sukses.

### 👑 Fitur Admin
- Manajemen **Event** (Tambah, Edit, Hapus, Upload Banner).
- Manajemen **Pendaftar & Status Pembayaran**.
- Upload **Sertifikat** kelulusan untuk para peserta.
- Pengaturan kustomisasi link Sosial Media.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel (PHP)
- **Frontend**: Blade Templating, Vanilla CSS (Glassmorphism UI)
- **Database**: MySQL
- **Payment Gateway**: Midtrans
- **Package Tambahan**:
  - `simplesoftwareio/simple-qrcode` (Untuk generate QR)
  - `picqer/php-barcode-generator` (Untuk generate Barcode)

---

## 🚀 Cara Instalasi

Jika kamu ingin menjalankan project ini di komputer lokalmu, ikuti langkah-langkah berikut:

### 1. Kebutuhan Sistem
Pastikan di komputermu sudah ter-install:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB

### 2. Clone & Setup Project
```bash
# Clone repository
git clone https://github.com/alen12344/LSM-EVENT.git

# Masuk ke folder project
cd LSM-EVENT

# Install dependencies PHP & Node.js
composer install
npm install

# Copy file .env
copy .env.example .env  # (Untuk Windows)
cp .env.example .env    # (Untuk Mac/Linux)

# Generate Application Key
php artisan key:generate
```

### 3. Konfigurasi Database & Midtrans
Buka file `.env`, lalu atur bagian database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```
Atur juga konfigurasi Midtrans kamu (buat akun Sandbox di Midtrans):
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxx
MIDTRANS_IS_PRODUCTION=false
```

### 4. Migrasi Database & Seeding
```bash
# Jalankan migrasi dan isi data awal (akun Admin bawaan)
php artisan migrate:fresh --seed
```

### 5. Jalankan Server Lokal
Karena kita menggunakan Vite untuk aset (CSS/JS), kamu butuh **dua terminal**:

**Terminal 1 (Laravel Server):**
```bash
php artisan serve
```

**Terminal 2 (Vite Assets):**
```bash
npm run dev
```

Buka website di browser: `http://localhost:8000`

---

## 🔑 Akun Default Admin

Setelah melakukan `migrate --seed`, kamu bisa login menggunakan akun admin berikut:

- **Email:** `admin@lms.com`
- **Password:** `password`

---

## 💡 Kontribusi
Project ini dikembangkan untuk kebutuhan manajemen event yang modern, cepat, dan responsif dengan tema visual "Vivid Dark Glassmorphism".

Jika ada error, silakan buat *Issues* di repository ini!
