# lib-sis

**Sistem Informasi Perpustakaan Sekolah (Library Information System)** — aplikasi web berbasis **Laravel 12 + Inertia.js + React 19** dengan dua peran utama: **Admin** (petugas perpustakaan) dan **Siswa**.

## Fitur

### Admin
- Manajemen buku & kategori (import/export)
- Peminjaman & pengembalian (denda/keterlambatan otomatis — `FineStatus`, `LoanStatus`)
- Kunjungan perpustakaan (library visits)
- Manajemen user & kenaikan kelas (user promotion)
- Export laporan (Excel/PDF: `maatwebsite/excel`, `barryvdh/laravel-dompdf`): Fines, Loans, Returns, Visits
- Notifikasi, pengaturan (settings), dashboard monitoring

### Siswa
- Katalog buku, peminjaman, pengembalian, riwayat denda
- Kunjungan perpustakaan, notifikasi, pengaturan akun

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12, PHP ^8.4, Laravel Octane |
| Frontend | Inertia 2 + React 19 + Tailwind CSS 4 |
| Storage | AWS S3 (flysystem) |
| Laporan | Excel (maatwebsite), PDF (dompdf) |
| Routing | Laravel Wayfinder |
| Testing | Pest 4 |

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve      # atau: php artisan octane:start
```

Konfigurasi tambahan (S3, mail, database) ada di `.env.example`.

## Testing

```bash
php artisan test       # / vendor/bin/pest
```

## Struktur Proyek (ringkas)

```
├── app/
│   ├── Enums/               # LoanStatus, FineStatus, UserRole, FileType, dll.
│   ├── Exports/             # Export Excel (Fines, Loans, Returns, Visits)
│   └── Http/Controllers/
│       ├── Admin/           # Book, Loan, Return, Fine, Visit, User, Setting, ...
│       └── Siswa/           # Book, Loan, Return, Fine, Visit, Clearance, ...
├── routes/web.php
└── composer.json
```

## Lisensi

MIT (sesuai `composer.json`).
