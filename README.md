# CIVITI

**Student Portfolio & Achievement Platform** untuk mahasiswa Jurusan Teknologi Informasi, Politeknik Negeri Samarinda (POLNES).

Mahasiswa memakai CIVITI untuk memamerkan proyek, mencatat prestasi, dan membagikan profil portofolio. Admin Jurusan memverifikasi akun dan sertifikat.

> Proyek UAS mata kuliah Pemrograman Web Interaktif.

## Fitur

**Pengunjung**
- Menjelajahi karya dengan pencarian (judul, deskripsi, nama, NIM) serta filter kategori dan program studi
- Membuka detail proyek dan profil publik mahasiswa

**Mahasiswa**
- Daftar akun, lalu masuk dengan email, NIM, atau username setelah admin menyetujui
- Tambah, ubah, dan hapus proyek dengan gambar sampul serta tautan demo
- Thumbnail dan pemutar video otomatis untuk tautan YouTube
- Mencatat prestasi dan mengunggah sertifikat untuk diverifikasi
- Menyukai proyek (like)
- Mengatur profil, memotong foto profil, mengganti password, dan menghapus akun
- Mencetak profil ke PDF lewat fitur cetak browser

**Admin**
- Menyetujui atau menolak pendaftaran akun
- Memeriksa sertifikat, lalu menyetujui atau menolak prestasi
- Mengaktifkan, menonaktifkan, mengubah peran, dan menghapus pengguna
- Melihat statistik dan sebaran mahasiswa per program studi

Antarmuka menyediakan mode terang dan gelap.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP native (tanpa framework), PDO |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript (vanilla) |
| Server lokal | XAMPP (Apache + MySQL) |
| Font | Bricolage Grotesque, Figtree (Google Fonts) |

## Instalasi

### Prasyarat
- XAMPP dengan PHP 7.4 atau lebih baru (disarankan 8.x)
- Ekstensi PHP `pdo_mysql`, `mbstring`, dan `fileinfo`

### Langkah

1. Clone repositori ke folder `htdocs`. Nama folder harus `civiti`.

   ```bash
   cd C:/xampp/htdocs
   git clone <URL-REPOSITORI> civiti
   ```

2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.

3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu unggah `database/civiti.sql`. Skrip ini membuat database `civiti` beserta tabelnya.

4. Sesuaikan `config/database.php` jika pengaturanmu berbeda:

   ```php
   define('BASE_URL', '/civiti');
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'civiti');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. Pastikan folder `uploads/projects/` ada dan bisa ditulis. Aplikasi membuat `uploads/avatars/` dan `uploads/certificates/` saat unggahan pertama.

6. Buka `http://localhost/civiti`.

### Membuat akun admin

Daftar akun lewat halaman **Daftar**, lalu jalankan SQL berikut di phpMyAdmin:

```sql
USE civiti;
UPDATE users
SET role = 'admin', status_verifikasi = 'disetujui', aktif = 1
WHERE username = 'usernameanda';
```

## Alur Penggunaan

1. Mahasiswa mendaftar. Status akun: `menunggu`.
2. Admin mencocokkan NIM dan program studi, lalu menyetujui akun.
3. Mahasiswa masuk, mengunggah proyek, dan mengajukan prestasi.
4. Admin memeriksa sertifikat. Prestasi yang lolos tampil di profil publik.

## Struktur Folder

```text
civiti/
├── actions/          # Pemroses form (login, register, simpan, hapus, like)
├── admin/            # Dashboard, kelola pengguna, verifikasi prestasi
├── assets/
│   ├── css/          # style.css
│   ├── img/          # logo.png, favicon.png
│   └── js/           # main.js
├── config/           # Koneksi database
├── database/         # civiti.sql
├── includes/         # auth, functions, header, navbar, footer
├── uploads/          # Foto profil, gambar proyek, sertifikat
├── index.php         # Beranda
├── explore.php       # Jelajahi karya
├── profile.php       # Profil publik
├── dashboard.php     # Dashboard mahasiswa
└── ...               # Halaman lain
```

## Struktur Database

```mermaid
erDiagram
    users ||--o{ projects : memiliki
    users ||--o{ achievements : memiliki
    users ||--o{ project_likes : memberi
    projects ||--o{ project_likes : menerima
```

| Tabel | Isi |
|---|---|
| `users` | Akun, profil, peran, status verifikasi |
| `projects` | Karya portofolio |
| `achievements` | Prestasi dan berkas sertifikat |
| `project_likes` | Like (satu per pengguna per proyek) |

## Keamanan

- Query memakai prepared statement (PDO)
- Password di-hash dengan `password_hash()`
- Form aksi memakai token CSRF
- ID sesi diganti setelah login
- Output di-escape dengan `htmlspecialchars()`
- Unggahan diperiksa ukuran dan tipe MIME, lalu diberi nama acak

| Jenis unggahan | Format | Maksimal |
|---|---|---|
| Gambar proyek | JPG, PNG, WebP | 2 MB |
| Foto profil | JPG, PNG, WebP | 2 MB |
| Sertifikat | PDF, JPG, PNG, WebP | 3 MB |

## Pengembang

**Bagas Adhek Aryanto**
NIM 256651050, Kelas TIM 3B
D4 Teknik Informatika Multimedia, Jurusan Teknologi Informasi, Politeknik Negeri Samarinda
