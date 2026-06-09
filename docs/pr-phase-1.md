# PR Phase 1: Foundation, Tenancy, and App Shell

## Summary
Phase 1 fokus pada fondasi aplikasi agar fase berikutnya bisa menambahkan modul HR tanpa mengubah arsitektur besar. PR ini mencakup bootstrap project Laravel + Inertia + Vue 3 JavaScript, setup PostgreSQL shared-table multi-tenancy dengan `tenant_id`, auth dasar + RBAC role tetap, platform/tenant app shell, dan fondasi PWA.

## Goals
- Menyiapkan codebase awal yang siap dikembangkan untuk HR Management SaaS.
- Mengunci arsitektur multi-tenant MVP dengan `shared tables + tenant_id`.
- Menyediakan authentication dan authorization dasar untuk role utama.
- Menyediakan shell UI terpisah untuk `platform`, `tenant admin`, dan `employee`.
- Menyediakan fondasi operasional: queue, scheduler, audit log dasar, dan tenant provisioning.

## In Scope
- Bootstrap Laravel dengan starter kit `Inertia + Vue 3`.
- Frontend `JavaScript only` pada seluruh file Vue SFC.
- Setup `Tailwind CSS 4 + daisyUI 5`.
- Konfigurasi PostgreSQL shared-table multi-tenancy.
- Tabel platform dan tenant data tetap berada dalam satu database PostgreSQL dengan pemisahan melalui `tenant_id`.
- Tenant model, subscription model, plan model, invoice model, provisioning flow dasar.
- Subdomain-based tenant resolution.
- Auth email/password.
- RBAC role tetap:
  - `platform_super_admin`
  - `tenant_owner`
  - `hr_admin`
  - `manager`
  - `employee`
- Layout dan navigation shell untuk:
  - platform admin
  - tenant admin
  - employee self-service
- PWA shell:
  - manifest
  - service worker dasar
  - installable app
  - shortcut check-in/out placeholder
- Audit log dasar untuk aksi sensitif awal.
- Queue jobs untuk provisioning tenant dan email dasar.
- Scheduler stub untuk reminder dan recurring jobs.

## Out of Scope
- Payroll
- Recruitment
- Appraisal
- Asset management
- SSO
- Dynamic permission builder
- Attendance biometric integration
- Attendance business flow penuh
- Leave flow penuh
- Online payment gateway
- Offline attendance sync

## Deliverables
### 1. Project Foundation
- Laravel app baru berhasil dibootstrap.
- Inertia + Vue 3 aktif.
- Semua komponen frontend menggunakan JavaScript, bukan TypeScript.
- Tailwind 4 dan daisyUI 5 terpasang dan dipakai di layout utama.

### 2. Multi-Tenancy Foundation
- Data platform dan tenant berada di database PostgreSQL yang sama.
- Tabel platform utama mencakup:
  - tenants
  - plans
  - subscriptions
  - invoices
  - audit logs global
- Tabel operasional tenant menggunakan `tenant_id` sebagai boundary utama.
- Tenant context di-resolve dari subdomain.
- Middleware, global scope, atau service layer memastikan query tenant selalu ter-filter ke `tenant_id` yang benar.

### 3. Authentication and RBAC
- Login, logout, forgot password, reset password, email verification.
- Role assignment dasar.
- Policy/authorization gate untuk memisahkan akses platform dan tenant.
- User platform tidak bisa masuk ke tenant area tanpa konteks yang valid.

### 4. App Shell
- Halaman dasar dan layout untuk:
  - platform dashboard
  - tenant admin dashboard
  - employee dashboard
- Sidebar/topbar/navigation berbeda per area.
- Bahasa default Indonesia.
- Struktur frontend dipisah per area:
  - `platform`
  - `tenant/admin`
  - `tenant/employee`

### 5. Billing and Onboarding Skeleton
- Plan tier dasar dengan employee limit dan feature flags.
- Tenant signup flow:
  - self-signup menghasilkan `pending_activation`
  - internal provisioning menghasilkan tenant aktif
- Invoice manual dasar:
  - create invoice
  - upload proof placeholder/form
  - activation status workflow

### 6. PWA and Ops Baseline
- Web app dapat di-install sebagai PWA.
- Manifest dan icon set dasar tersedia.
- Service worker cache shell asset dasar.
- Queue dan scheduler terkonfigurasi.
- Audit log event dasar tercatat untuk provisioning, activation, dan auth event penting.

## Proposed Data Contracts
- `Plan`: `code`, `name`, `monthly_price`, `annual_price`, `employee_limit`, `feature_flags`
- `Subscription`: `tenant_id`, `plan_id`, `status`, `starts_at`, `ends_at`, `billing_cycle`, `grace_until`
- `Tenant`: `name`, `slug`, `subdomain`, `status`, `timezone`, `locale`
- `Invoice`: `tenant_id`, `subscription_id`, `invoice_number`, `amount`, `status`, `due_date`, `payment_reference`, `proof_path`
- `User`: `name`, `email`, `password`, `role`, `tenant_id optional`
- `AuditLog`: `actor_id`, `tenant_id optional`, `action`, `target_type`, `target_id`, `metadata`, `acted_at`
- `Employee`: `tenant_id`, `user_id optional`, `employee_code`, `employment_status`, `employment_type`, `manager_id optional`

## Implementation Notes
- Gunakan bounded context ringan di backend:
  - `Platform`
  - `Tenancy`
  - `Billing`
  - `Shared/Auth`
- Gunakan pendekatan tenancy yang sederhana untuk MVP:
  - tabel platform seperti `tenants`, `plans`, `subscriptions`, `invoices`
  - tabel operasional tenant seperti `users`, `employees`, dan domain HR lain memakai `tenant_id`
- Semua query tenant wajib melewati tenant context resolver atau abstraction yang memaksa filter `tenant_id`.
- Frontend disusun berdasarkan area akses, bukan berdasarkan jenis komponen generik dulu.
- Seed data awal minimal:
  - default platform super admin
  - default plans
  - sample pending tenant
- PWA shortcut check-in/out pada phase ini cukup menuju route placeholder.

## Acceptance Criteria
- Aplikasi bisa dijalankan lokal dengan stack yang dipilih.
- User platform dapat login dan membuka dashboard platform.
- Tenant baru bisa diprovision dan record tenant terbentuk dengan konfigurasi awal.
- Tenant subdomain me-render tenant dashboard yang benar.
- Role-based access berjalan untuk area platform vs tenant.
- Self-signup tenant membuat tenant `pending_activation`.
- Manual activation dapat mengubah status tenant/subscription menjadi aktif.
- PWA manifest valid dan app bisa di-install di browser yang mendukung.

## Test Plan
- Feature test untuk auth flow.
- Feature test untuk tenant provisioning.
- Feature test untuk tenant isolation via subdomain dan `tenant_id` scoping.
- Feature test untuk RBAC access:
  - platform user ke platform route
  - tenant admin ke tenant route
  - employee diblokir dari admin route
- Feature test untuk self-signup dan manual activation.
- Smoke test untuk render dashboard platform, tenant admin, dan employee.
- Basic PWA asset/manifest validation.

## Risks / Notes
- Shared-table multi-tenancy menuntut disiplin tinggi agar semua query tenant selalu ter-scope dengan benar.
- Struktur auth harus jelas antara user platform dan user tenant agar policy tidak bocor.
- Phase 1 sengaja fokus ke pondasi; modul HR operasional masuk phase berikutnya.

## Phase 1 Definition of Done
- Foundation stack selesai dan berjalan.
- Multi-tenant provisioning berbasis `tenant_id` berjalan.
- Auth + RBAC dasar aktif.
- App shell platform/tenant/employee tersedia.
- PWA shell tersedia.
- Billing/onboarding skeleton tersedia.
- Test baseline utama lulus.
