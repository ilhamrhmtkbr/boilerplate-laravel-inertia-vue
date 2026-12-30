# Laravel Inertia Vue Boilerplate

Boilerplate Laravel + Inertia + Vue 3 dengan struktur DDD, session auth, hak akses (Spatie), serta export Excel dan PDF.

## Kebutuhan
- Laravel 11+ (diuji di Laravel 13, PHP 8.3)
- Composer, Node.js 20.19+, bash 4.4+
- `setup-project-inertia-vue.sh` di folder proyek
- Komponen Vue milik Anda, karena tidak dibuat oleh script ini:
    - `resources/js/Components/Common/`: Breadcrumb, Button, CardWrapper, DataWrapper, ExportDocs, Filter, FormField, LoadingSpinner, Modal, NoData, Pagination, SectionTitle, Table, Toast
    - `resources/js/Layouts/Components/`: BottomNav, ContentFooter, ContentHeader, ContentSection, Sidebar

## Instalasi
Gunakan proyek Laravel baru, tanpa starter kit.

```bash
composer require spatie/laravel-permission maatwebsite/excel barryvdh/laravel-dompdf inertiajs/inertia-laravel tightenco/ziggy
bash setup-project-inertia-vue.sh
# salin komponen Vue Anda ke resources/js

npm install
npm install @inertiajs/vue3 vue
npm install -D @vitejs/plugin-vue
cp vite.config.vue.js vite.config.js

php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
php artisan app:make-admin admin@contoh.com
```

## Menjalankan
Buka dua terminal:

```bash
php artisan serve
npm run dev
```

Lalu buka `http://localhost:8000/login`.

## Konfigurasi
Lihat `ENV_ADDITIONS_VUE.md` untuk isi `.env` (bahasa, reCAPTCHA, login Google, email, Slack).

## Menambah module atau entity
1. Tambahkan di `MODULES` dalam `setup-project-inertia-vue.sh`, dengan format `nama_tabel:NamaEntity`.
2. Jalankan:

```bash
bash setup-project-inertia-vue.sh
php artisan migrate
php artisan app:sync-permissions
```

File yang sudah ada tidak ditimpa. Hindari `--force` sebelum commit.

## Struktur
| Folder | Isi |
|---|---|
| `app/Domain` | Aturan bisnis |
| `app/Application` | Action dan DTO |
| `app/Infrastructure` | Database dan export |
| `app/Presentation` | Controller, request, policy |
| `resources/js/Pages` | Halaman Vue |

## Test
```bash
php artisan test
```