# lib-sis

A **School Library Information System** web app built on **Laravel 12 + Inertia.js + React 19** with two main roles: **Admin** (library staff) and **Student** (siswa).

## Features

### Admin
- Book and category management (import/export)
- Loans and returns with automatic overdue fines (`FineStatus`, `LoanStatus`)
- Library visit tracking
- User management and year promotion (user promotion)
- Report exports (Excel/PDF via `maatwebsite/excel` and `barryvdh/laravel-dompdf`): fines, loans, returns, visits
- Notifications, settings, and a monitoring dashboard

### Student
- Book catalog, loans, returns, fine history
- Library visits, notifications, account settings

## Tech Stack

| Component | Technology |
|---|---|
| Backend | Laravel 12, PHP ^8.4, Laravel Octane |
| Frontend | Inertia 2 + React 19 + Tailwind CSS 4 |
| Storage | AWS S3 (flysystem) |
| Reports | Excel (maatwebsite), PDF (dompdf) |
| Routing | Laravel Wayfinder |
| Testing | Pest 4 |

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve      # or: php artisan octane:start
```

Additional configuration (S3, mail, database) is documented in `.env.example`.

## Testing

```bash
php artisan test       # or: vendor/bin/pest
```

## Project Structure (summary)

```
├── app/
│   ├── Enums/               # LoanStatus, FineStatus, UserRole, FileType, etc.
│   ├── Exports/             # Excel exports (fines, loans, returns, visits)
│   └── Http/Controllers/
│       ├── Admin/           # Book, Loan, Return, Fine, Visit, User, Setting, ...
│       └── Siswa/           # Book, Loan, Return, Fine, Visit, Clearance, ...
├── routes/web.php
└── composer.json
```

## License

MIT (per `composer.json`).
