# Phase 1 Task List

## Epic 1: Project Foundation
- [x] Bootstrap Laravel app dengan starter kit `Inertia + Vue 3`.
- [x] Pastikan seluruh frontend menggunakan `Vue 3 JavaScript only`.
- [x] Install dan konfigurasi `Tailwind CSS 4`.
- [x] Install dan konfigurasi `daisyUI 5`.
- [x] Set locale default ke `id-ID`.
- [x] Siapkan struktur folder backend per context: `Platform`, `Tenancy`, `Billing`, `Shared/Auth`.
- [x] Siapkan struktur folder frontend per area: `platform`, `tenant/admin`, `tenant/employee`.
- [x] Tambahkan environment example untuk PostgreSQL, queue, mail, dan app URL/subdomain.

## Epic 2: Multi-Tenancy Core
- [x] Buat model dan migration landlord untuk `tenants`.
- [x] Tambahkan kolom `tenant_id` ke seluruh tabel tenant-scoped yang dibutuhkan di Phase 1.
- [x] Buat tenant context resolver berbasis subdomain.
- [x] Buat middleware atau service layer untuk memaksa tenant context aktif di tenant routes.
- [x] Tambahkan global scope atau pattern query yang konsisten untuk filter `tenant_id`.
- [x] Tambahkan proteksi agar query tenant tidak jalan tanpa tenant context yang valid.
- [x] Tambahkan seed/default setting tenant saat provisioning.

## Epic 3: Authentication and RBAC
- [x] Aktifkan auth flow Laravel: login, logout, forgot password, reset password, email verification.
- [x] Definisikan role tetap: `platform_super_admin`, `tenant_owner`, `hr_admin`, `manager`, `employee`.
- [x] Buat role assignment flow dasar untuk user platform dan user tenant.
- [x] Buat gate/policy untuk memisahkan akses `platform` dan `tenant`.
- [x] Pastikan user tenant tidak bisa mengakses platform route.
- [x] Pastikan platform user tidak bisa mengakses tenant route tanpa context yang benar.

## Epic 4: Platform and Tenant Shell
- [x] Buat layout `platform` dengan navigation dasar.
- [x] Buat layout `tenant admin` dengan navigation dasar.
- [x] Buat layout `employee` dengan navigation dasar.
- [x] Buat halaman dashboard placeholder untuk ketiga area.
- [x] Buat landing page/public page dasar untuk produk SaaS.
- [x] Buat halaman signup tenant baru.
- [x] Buat halaman status `pending activation` untuk tenant hasil self-signup.

## Epic 5: Billing and Onboarding Skeleton
- [x] Buat model dan migration landlord untuk `plans`.
- [x] Buat model dan migration landlord untuk `subscriptions`.
- [x] Buat model dan migration landlord untuk `invoices`.
- [x] Tambahkan seed default plan tiers.
- [x] Implementasikan flow self-signup tenant dengan status `pending_activation`.
- [x] Implementasikan flow internal provisioning tenant aktif.
- [x] Buat halaman/platform tool untuk melihat daftar tenant.
- [x] Buat halaman/platform tool untuk aktivasi tenant dan subscription.
- [x] Buat upload/form bukti pembayaran manual.
- [x] Tambahkan status workflow invoice dan subscription minimum.

## Epic 6: PWA Baseline
- [x] Tambahkan `manifest.webmanifest`.
- [x] Siapkan icon set dasar untuk PWA.
- [x] Tambahkan service worker untuk shell asset caching dasar.
- [x] Tambahkan metadata installable app.
- [x] Tambahkan shortcut PWA untuk check-in/out placeholder.
- [ ] Verifikasi install prompt di browser yang mendukung.

## Epic 7: Audit, Queue, and Scheduler
- [x] Buat tabel/model audit log dasar.
- [x] Catat audit log untuk auth event penting.
- [x] Catat audit log untuk tenant provisioning dan activation.
- [x] Konfigurasi queue driver untuk job async.
- [x] Buat job provisioning tenant.
- [x] Buat job email dasar untuk onboarding/activation.
- [x] Tambahkan scheduler stub untuk invoice due reminder.
- [x] Tambahkan scheduler stub untuk contract reminder.
- [x] Tambahkan scheduler stub untuk leave accrual placeholder.

## Epic 8: Seeders and Developer Setup
- [x] Buat seeder default platform super admin.
- [x] Buat seeder default plan tiers.
- [x] Buat sample tenant pending activation.
- [x] Dokumentasikan langkah setup lokal di `README`.
- [x] Dokumentasikan kebutuhan subdomain lokal untuk pengujian tenant.

## Epic 9: Test Baseline
- [x] Tambahkan feature test auth flow.
- [x] Tambahkan feature test tenant provisioning.
- [x] Tambahkan feature test tenant isolation berbasis subdomain dan `tenant_id`.
- [x] Tambahkan feature test RBAC platform vs tenant.
- [x] Tambahkan feature test self-signup tenant.
- [x] Tambahkan feature test manual activation subscription.
- [x] Tambahkan smoke test dashboard platform.
- [x] Tambahkan smoke test dashboard tenant admin.
- [x] Tambahkan smoke test dashboard employee.
- [x] Tambahkan validasi basic untuk manifest/PWA asset availability.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` sebelum task lain.
- [ ] Lanjutkan ke `Epic 2` dan `Epic 3` sebagai fondasi akses data.
- [ ] Kerjakan `Epic 4` dan `Epic 5` setelah tenancy dan auth stabil.
- [ ] Tambahkan `Epic 6` dan `Epic 7` setelah shell utama berjalan.
- [ ] Tutup Phase 1 dengan `Epic 8` dan `Epic 9`.
