# Layanan Konseling Telkom University — Prototipe

Prototipe web dari Figma "Sakadang Kuya – UI/UX Layanan Konseling". Kebutuhan ada di [`../PRD.md`](../PRD.md), token desain di [`../DESIGN.md`](../DESIGN.md).

Tahap saat ini: semua layar membaca dan menulis basis data (data dummy dari seeder). Belum ada SSO Microsoft. PDF hasil konseling dibuat dengan laravel-dompdf saat diunduh.

## Akun demo

| Peran | Cara masuk |
|---|---|
| Mahasiswa (Rizky Pratama) | `/masuk` → pilih Mahasiswa → Masuk dengan akun Microsoft (login demo: aktif di `local`/`testing` atau saat `DEMO_LOGIN=true`) |
| Konselor (Dewi Anggraini) | `/masuk` → pilih Konselor → Masuk dengan akun Microsoft (login demo) |
| Admin | `/admin/masuk` · `admin.konseling@telkomuniversity.ac.id` · kata sandi dari `SEED_ADMIN_PASSWORD` (bawaan `password`) |

## Menjalankan

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed   # skema + data dummy (Tabel IV.7)
npm run build        # atau: npm run dev
php artisan serve    # http://localhost:8000
php artisan test
```

## Deploy ke Vercel + Supabase

1. Supabase → Project Settings → Database → Connect → **Session pooler** (port 5432). Jangan pakai Transaction pooler (6543) atau direct connection (IPv6 saja).
2. Isi tabel dari lokal sekali (ganti kata sandi admin dulu, repo ini publik):
   ```bash
   DB_CONNECTION=pgsql DB_HOST=aws-0-<region>.pooler.supabase.com DB_PORT=5432 DB_DATABASE=postgres \
   DB_USERNAME=postgres.<project-ref> DB_PASSWORD=<sandi-db> DB_SSLMODE=require \
   SEED_ADMIN_PASSWORD=<sandi-admin-baru> php artisan migrate:fresh --seed --force
   ```
3. Vercel → Import repo. `vercel.json` sudah mengatur runtime `vercel-php`, region `hnd1` (Tokyo, sama dengan Supabase `ap-northeast-1`; ganti jika region Supabase berbeda), session cookie, path `/tmp`, dan `DB_CONNECTION=pgsql`. Isi Environment Variables:
   `APP_KEY` (hasil `php artisan key:generate --show`), `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `APP_LOCALE=id`, `DEMO_LOGIN=true`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
4. Aset CSS/JS diambil dari `public/build` yang ikut di-commit. Setelah mengubah tampilan, jalankan `npm run build` lalu commit.

## Struktur

| Lokasi | Isi |
|---|---|
| `resources/css/app.css` | Token Figma (warna, radius) sebagai tema Tailwind v4 |
| `resources/svg/` | 15 ikon dari komponen `icon/*` Figma |
| `resources/views/components/` | Komponen Figma: `button`, `badge`, `field`, `nav-item`, `time-slot` (Slot), `day-chip`, plus `table`, `note`, `modal`, `card` |
| `resources/views/components/layouts/` | `auth` (halaman masuk) dan `app` (Top Bar + sidebar per peran) |
| `resources/views/{auth,mahasiswa,konselor,admin}/` | Satu view per frame Figma; komentar di baris pertama menyebut node ID-nya |
| `resources/views/pdf/hasil.blade.php` | Templat PDF hasil konseling (dirender laravel-dompdf) |
| `app/Http/Controllers/` | `MahasiswaController`, `KonselorController`, `AdminController`, `AuthController` |
| `app/Models/` | Model per tabel ERD; `AuditLog::catat()` dipakai setiap aksi penting |
| `database/seeders/DummySeeder.php` | Data dummy sesuai Tabel IV.7 (seed tetap 2026) |
| `routes/web.php` | Route per layar; state modal (konfirmasi, berhasil, slot diambil, batalkan) punya URL sendiri |

## Sinkron ulang dari Figma

Pakai [figma-cli](https://github.com/silships/figma-cli) Safe Mode (plugin FigCli di Figma Desktop):

```bash
figma-cli export css                          # token terbaru, salin ke @theme di app.css
figma-cli export node <id> -f svg -o icon.svg # ikon
figma-cli export node <frameId> -o ref.png    # referensi layar
```
