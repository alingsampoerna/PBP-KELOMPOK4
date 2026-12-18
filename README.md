# UMC CARE

Aplikasi web untuk **melaporkan dan menindaklanjuti kerusakan fasilitas kampus**. Mahasiswa mengirim laporan (lengkap dengan foto), admin mengelola dan menugaskan laporan, lalu petugas lapangan mengerjakan perbaikan dan mengajukan bukti penyelesaian.

> Dibuat oleh **Muhammad Athaya Lingga Mahesa** (NIM 240511152).

## Daftar Isi

- [Fitur](#fitur)
- [Alur Status Laporan](#alur-status-laporan)
- [Teknologi](#teknologi)
- [Kebutuhan Sistem](#kebutuhan-sistem)
- [Instalasi](#instalasi)
- [Akun Admin Awal](#akun-admin-awal)
- [Struktur Folder](#struktur-folder)
- [Catatan Keamanan](#catatan-keamanan)

## Fitur

Aplikasi memiliki tiga peran dengan hak akses terpisah.

### Mahasiswa
- Registrasi dan login
- Membuat laporan kerusakan fasilitas beserta foto
- Melihat daftar dan detail laporan miliknya, serta memantau statusnya
- Mengelola profil dan mengganti password

### Petugas
- Melihat tugas yang diberikan (semua, sedang diproses, menunggu verifikasi)
- Mengajukan penyelesaian tugas dengan foto bukti dan catatan
- Melihat riwayat tugas
- Mengelola profil dan mengganti password

### Admin
- Dashboard dan statistik laporan
- Mengelola laporan: melihat detail, foto laporan, foto bukti, dan mengubah status
- Mengelola kategori kerusakan (tambah, ubah, hapus)
- Mengelola akun petugas (tambah, ubah, hapus, aktif/nonaktif)
- Pengaturan aplikasi dan ganti password

## Alur Status Laporan

```
menunggu → diproses → menunggu_verifikasi → selesai
    └──────────────────────────────────────→ ditolak
```

1. Mahasiswa mengirim laporan (`menunggu`).
2. Admin menugaskan laporan ke petugas (`diproses`).
3. Petugas mengajukan penyelesaian beserta bukti (`menunggu_verifikasi`).
4. Admin memverifikasi hingga laporan `selesai`, atau menandainya `ditolak`.

Setiap perubahan status dicatat pada riwayat laporan.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Bahasa | PHP 8.2+ |
| Framework | CodeIgniter 4 (v4.7) |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, dan JavaScript |
| Lingkungan lokal | XAMPP |
| Versi kode | Git dan GitHub |

## Kebutuhan Sistem

- PHP **8.2 atau lebih baru** dengan ekstensi `intl`, `mbstring`, `json`, dan `mysqlnd`
- MySQL atau MariaDB
- [Composer](https://getcomposer.org/)
- Git

Jika memakai XAMPP, aktifkan ekstensi `intl` di `php.ini` (hapus tanda `;` pada baris `extension=intl`), lalu restart Apache.

## Instalasi

1. **Clone repository**

   ```bash
   git clone <url-repository-anda>
   cd campuscare
   ```

2. **Pasang dependensi**

   ```bash
   composer install
   ```

3. **Buat database** kosong di MySQL, misalnya `campuscare_baru`.

4. **Buat file `.env`** di root proyek, lalu sesuaikan dengan lingkungan Anda:

   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = campuscare_baru
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306

   # Password akun admin awal (minimal 8 karakter, wajib huruf dan angka).
   # Jika dikosongkan, password acak dibuat dan ditampilkan sekali di terminal.
   admin.password = GantiPasswordIni123
   ```

5. **Jalankan migrasi dan seeder**

   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```

   Seeder membuat akun admin, kategori kerusakan, data petugas, dan pengaturan awal.

6. **Jalankan aplikasi**

   ```bash
   php spark serve
   ```

   Buka `http://localhost:8080`.

   Jika memakai XAMPP, arahkan virtual host ke folder **`public`**, bukan ke root proyek, agar kode aplikasi tidak terekspos.

## Akun Admin Awal

| Field | Nilai |
| --- | --- |
| Email | `admin@kampus.ac.id` |
| Password | Nilai `admin.password` di `.env`, atau password acak yang tampil **sekali** di terminal saat seeding |

Segera ganti password lewat menu **Pengaturan** setelah login pertama. Akun mahasiswa dibuat lewat halaman registrasi, sedangkan akun petugas ditambahkan oleh admin.

## Struktur Folder

```
campuscare/
├── app/
│   ├── Config/          # Konfigurasi (Routes, Filters, Database, dll.)
│   ├── Controllers/
│   │   ├── Admin/       # Dashboard, Laporan, Kategori, Petugas, Statistik, Pengaturan
│   │   ├── Mahasiswa/   # Dashboard, Laporan, Profil
│   │   ├── Petugas/     # Dashboard, Tugas, Profil
│   │   └── Auth.php     # Login, registrasi, logout
│   ├── Database/
│   │   ├── Migrations/  # Skema tabel
│   │   └── Seeds/       # Data awal
│   ├── Filters/         # AuthFilter (cek peran) dan GuestFilter
│   ├── Helpers/         # ui_helper
│   ├── Models/          # Report, Category, Officer, User, Setting, dll.
│   └── Views/           # Layout (admin, student, officer, auth) dan halaman
├── public/              # Document root: index.php dan assets (CSS/JS)
├── tests/               # Pengujian
└── writable/            # Cache, log, session, dan file unggahan
```

## Catatan Keamanan

- File `.env` berisi kredensial dan **tidak boleh** di-commit atau dibagikan. Entri `.env` sudah ada di `.gitignore`.
- Gunakan `CI_ENVIRONMENT = production` saat aplikasi dipasang di server sungguhan.
- Ganti password admin awal setelah login pertama.
- `LoadTestSeeder` hanya untuk uji beban. Jangan dijalankan di lingkungan produksi.

## Lisensi

Dibangun di atas CodeIgniter 4 yang dirilis di bawah [lisensi MIT](LICENSE).