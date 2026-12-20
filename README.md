# Web Portofolio (Laravel 12)

Aplikasi web portofolio untuk menampilkan profil, pengalaman, pendidikan, skill, dan daftar project. Dibangun menggunakan Laravel 12, Bootstrap 5.3.3, dan MySQL/MariaDB.

Fitur utamanya mencakup filter gabungan (search, kategori, tag, sorting, pagination), galeri gambar project, form kontak dengan queue dan rate limiting, panel admin untuk CRUD, REST API, serta konfigurasi Docker Compose.

## Domain dan Field Khusus

Entitas utama aplikasi ini adalah `projects` (katalog karya/project). Beberapa kolom khusus yang dipakai selain judul, deskripsi, dan relasi kategori/teknologi antara lain:

- `project_url` dan `repository_url`: tautan live demo dan kode sumber project.
- `project_date`: tanggal penyelesaian project.
- `is_featured`: penanda project unggulan untuk ditampilkan di beranda.
- `status`: status publikasi (`draft` atau `published`).

## Instalasi Lokal

1. Install dependensi PHP dan build aset frontend:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Salin file konfigurasi dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Atur koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan pastikan `QUEUE_CONNECTION=database` di file `.env`.
4. Jalankan migrasi dan seeder (mengisi 23 project published, data pendukung, dan akun contoh):
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Buat symlink storage agar thumbnail dan galeri dapat diakses:
   ```bash
   php artisan storage:link
   ```
6. Jalankan server dan queue worker di terminal terpisah:
   ```bash
   php artisan serve
   php artisan queue:work
   ```

## Akun Contoh

Otomatis dibuat melalui `DatabaseSeeder`:

| Role | Email | Password |
| :--- | :--- | :--- |
| admin | `admin@portfolio.test` | `password123` |
| admin | `admin@example.com` | `password123` |
| user | `user@example.com` | `password123` |

## Endpoint REST API

Semua endpoint di bawah ini menggunakan rate limiter `portfolio-api` (60 request/menit per IP):

- `GET /api/projects`: daftar project berstatus `published` (mendukung `?search=...` dan `?category=...`, pagination 9 item).
- `GET /api/projects/{slug}`: detail satu project berdasarkan `slug`.
- `GET /api/categories`: daftar kategori beserta jumlah project (`projects_count`).
- `GET /api/tags`: daftar teknologi/tag beserta jumlah project (`projects_count`).

Contoh respons `GET /api/projects/{slug}`:
```json
{
  "data": {
    "title": "Sistem Informasi Manajemen Laboratorium",
    "slug": "sistem-informasi-manajemen-laboratorium",
    "summary": "Sistem inventaris dan peminjaman alat laboratorium berbasis Laravel.",
    "thumbnail": null,
    "category": "Web Application",
    "technologies": ["Laravel", "MySQL"]
  }
}
```

## Catatan Deployment (Docker Compose)

Deployment produksi menggunakan `Dockerfile` (multi-stage build) dan `docker-compose.yml` dengan 3 service:

- `app`: PHP 8.2 + Apache (document root `public/`, port host `8012:80`), mount `.env` dan volume `storage-data`.
- `queue`: menjalankan `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` sebagai user `www-data`.
- `db`: MariaDB 11.4 dengan healthcheck dan volume `db-data` (port tidak diekspos ke publik).

Siapkan `.env` production terlebih dahulu (`APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mariadb`, `DB_HOST=db`), lalu jalankan:

```bash
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force --seed
docker compose exec -u www-data app php artisan optimize
```

## Diagram ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        string judul
        string slug UK
        bigint category_id FK
        string thumbnail
        string kategori
        string short_description
        mediumText deskripsi
        string gambar
        string tautan
        string project_url
        string repository_url
        date project_date
        boolean is_featured
        enum status
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    TECHNOLOGIES {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_TECHNOLOGY {
        bigint id PK
        bigint project_id FK
        bigint technology_id FK
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        integer sort_order
        timestamp created_at
        timestamp updated_at
    }

    SKILLS {
        bigint id PK
        string name
        string category
        integer level
        timestamp created_at
        timestamp updated_at
    }

    EXPERIENCES {
        bigint id PK
        string title
        string company
        string period
        text description
        timestamp created_at
        timestamp updated_at
    }

    EDUCATIONS {
        bigint id PK
        string institution
        string degree
        string period
        text description
        timestamp created_at
        timestamp updated_at
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES ||--o{ PROJECTS : "has many"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "has"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "has"
```

## Video UAS 

Link video demo: (https://drive.google.com/file/d/1sFjsEr93HVURSy5NthJl4mmwsVBKm1GD/view?usp=drive_link) 