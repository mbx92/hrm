# HR Management SaaS

Phase 1 foundation untuk HR Management SaaS berbasis `Laravel + PostgreSQL + Inertia + Vue 3 JavaScript + Tailwind CSS 4 + daisyUI 5`.

## Scope Saat Ini

- shared-table multi-tenancy dengan `tenant_id`
- auth dasar email/password + email verification
- role tetap: `platform_super_admin`, `tenant_owner`, `hr_admin`, `manager`, `employee`
- tenant self-signup dengan `pending_activation`
- platform dashboard dan tenant dashboard shell
- billing manual invoice baseline
- PWA manifest dan service worker dasar

## Local Setup

1. Install dependency:

```bash
composer install
npm install
```

2. Buat environment file dan generate app key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Pastikan PostgreSQL lokal tersedia dan database `hrmanagement` sudah dibuat.

4. Jalankan migrasi dan seeder:

```bash
php artisan migrate:fresh --seed
```

5. Jalankan aplikasi:

```bash
composer run dev
```

## Tenant Local Development

Central domain default:

- `hr.localhost`
- `localhost`
- `127.0.0.1`

Contoh tenant seeded:

- `contoh.localhost`

Kalau kamu memakai local DNS resolver seperti Herd, Valet, atau wildcard localhost di browser, tenant subdomain bisa langsung diuji.

## Akun Seed

- Platform admin:
  - email: `admin@hr.localhost`
  - password: `password`
- Tenant owner contoh:
  - email: `owner@contoh.localhost`
  - password: `password`
