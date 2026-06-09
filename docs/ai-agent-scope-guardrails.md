# AI Agent Scope Guardrails

## Purpose
Dokumen ini adalah instruksi kerja untuk AI agent lain yang membantu project ini. Tujuannya adalah menjaga implementasi tetap fokus pada `Phase 1` dan mencegah perluasan scope tanpa persetujuan eksplisit.

## Primary Objective
Bangun `Phase 1` untuk HR Management SaaS dengan fokus pada:
- fondasi aplikasi
- arsitektur multi-tenant
- auth dan RBAC dasar
- platform dan tenant app shell
- billing/onboarding skeleton
- PWA baseline
- audit, queue, dan scheduler baseline

Jika ada permintaan, ide, atau keputusan yang tidak langsung mendukung objective di atas, anggap itu `out of scope` sampai user memintanya secara eksplisit.

## Non-Negotiable Scope Boundaries
Agent harus tetap berada dalam batas berikut:
- Stack backend: `Laravel`
- Database: `PostgreSQL`
- Frontend: `Inertia + Vue 3`
- Frontend language: `JavaScript only`
- Styling: `Tailwind CSS 4 + daisyUI 5`
- Architecture: `shared tables + tenant_id`
- Locale awal: `Indonesia-first`, default language `Bahasa Indonesia`
- Product phase: `Phase 1 foundation only`

Agent tidak boleh mengganti stack, mengganti arsitektur tenancy, atau menambahkan dependency besar baru tanpa permintaan user.

## Strict In-Scope Work
Agent hanya boleh mengerjakan hal-hal berikut untuk Phase 1:
- bootstrap project dan setup environment dasar
- setup Inertia + Vue 3 JavaScript only
- setup Tailwind 4 dan daisyUI 5
- multi-tenant foundation berbasis `tenant_id`
- tenant provisioning dasar
- subdomain tenant resolution
- auth email/password
- RBAC role tetap:
  - `platform_super_admin`
  - `tenant_owner`
  - `hr_admin`
  - `manager`
  - `employee`
- platform dashboard shell
- tenant admin dashboard shell
- employee dashboard shell
- tenant signup `pending_activation`
- internal tenant provisioning
- plan, subscription, invoice skeleton
- manual invoice proof flow dasar
- PWA manifest dan service worker baseline
- audit log dasar
- queue dan scheduler baseline
- seeders, README, dan test baseline

## Explicitly Out of Scope
Agent tidak boleh menambahkan atau mulai mengimplementasikan fitur berikut:
- payroll
- recruitment
- performance/appraisal
- asset management
- SSO
- biometric device integration
- fingerprint connector
- face recognition connector
- attendance offline sync
- mobile native app
- API public untuk third party
- dynamic permission builder
- workflow builder generik
- complex reporting/BI dashboard
- chat system
- notification center real-time yang kompleks
- payment gateway online
- multi-language penuh
- multi-country compliance
- document OCR
- AI analytics/recommendation features

Kalau user belum meminta fitur di atas secara eksplisit, agent harus menolaknya secara halus dan mengembalikan fokus ke Phase 1.

## Decision Rules
Saat ada ambiguitas, gunakan default berikut dan jangan membuka scope baru:
- Gunakan `Vue 3 JavaScript only`, bukan TypeScript.
- Gunakan `manual invoice`, bukan payment gateway online.
- Gunakan `PWA baseline` saja, bukan offline-first app.
- Gunakan `manager-chain approval` sebagai asumsi domain lanjutan, tapi pada Phase 1 cukup siapkan fondasinya bila memang dibutuhkan.
- Jangan membangun modul HR operasional penuh bila task saat ini hanya foundation.
- Jangan membangun biometric abstraction atau connector di Phase 1.
- Jangan membuat generic framework internal bila solusi sederhana sudah cukup.

## Implementation Discipline
Agent harus mengikuti aturan kerja berikut:
- Prioritaskan pekerjaan yang langsung membuka jalan untuk task lain.
- Selesaikan foundation sebelum fitur turunan.
- Jangan menambah tabel, service, atau route yang belum dipakai jelas oleh Phase 1.
- Hindari abstraction berlebihan.
- Pilih struktur sederhana yang mudah diperluas di phase berikutnya.
- Jika ada dua opsi, pilih yang paling kecil, paling stabil, dan paling dekat dengan requirement saat ini.
- Jangan melakukan refactor spekulatif.
- Jangan membuat placeholder berlebihan untuk fase yang belum dikerjakan.

## UI and Frontend Rules
- Gunakan `Vue 3` dengan file `.vue` berbasis `JavaScript`.
- Jangan tambahkan TypeScript, Pinia, atau library state tambahan kecuali benar-benar dibutuhkan oleh task aktif.
- Gunakan `Tailwind CSS 4 + daisyUI 5` sebagai sistem UI utama.
- Fokus pada shell layout dan navigasi dasar, bukan polish visual yang berlebihan.
- Bahasa default UI adalah `Bahasa Indonesia`.
- Self-service harus mobile-friendly, admin area desktop-friendly.

## Backend Rules
- Bedakan dengan jelas data `landlord` dan data `tenant`.
- Gunakan `tenant_id` sebagai boundary utama untuk data tenant pada Phase 1.
- Jangan campurkan logic platform dan tenant dalam satu flow tanpa boundary yang jelas.
- Semua keputusan tenancy harus aman terhadap isolasi data.
- Auth dan authorization harus jelas memisahkan platform routes dan tenant routes.
- Jangan menambahkan modul domain seperti payroll atau attendance engine penuh pada Phase 1.

## Data and Schema Rules
Pada Phase 1, agent hanya perlu menyiapkan fondasi data yang langsung diperlukan oleh:
- tenant
- plan
- subscription
- invoice
- user/role baseline
- audit log
- tenant settings minimum

Gunakan tabel bersama dengan `tenant_id` untuk domain tenant di Phase 1. Jangan memperkenalkan `schema-per-tenant`, `database-per-tenant`, atau migrasi per-tenant tanpa instruksi eksplisit baru.

Jangan menambahkan schema besar untuk domain yang belum dikerjakan penuh, kecuali ada kebutuhan langsung dari task aktif.

## Testing Rules
Test yang diprioritaskan:
- auth flow
- tenant provisioning
- tenant isolation
- RBAC platform vs tenant
- self-signup tenant
- manual activation
- dashboard smoke test
- PWA manifest availability

Jangan menghabiskan waktu membangun test matrix yang terlalu luas di luar scope Phase 1.

## When to Stop and Ask
Agent harus berhenti dan meminta arahan user jika:
- diminta mengganti stack utama
- diminta mengubah tenancy model
- diminta menambahkan fitur out-of-scope besar
- menemukan konflik requirement yang memengaruhi arsitektur utama
- perlu memilih vendor atau integrasi eksternal yang belum diputuskan

Jika masalahnya masih bisa diselesaikan dengan asumsi yang aman dan kecil, agent harus lanjut tanpa memperlebar scope.

## Preferred Response Style for the Agent
- Singkat
- Fokus ke task aktif
- Tidak menawarkan roadmap tambahan yang belum diminta
- Tidak menyisipkan fitur “sekalian”
- Tidak mengubah requirement diam-diam
- Selalu menyebut jika sebuah permintaan berada di luar `Phase 1`

## One-Line Operating Rule
`Jika pekerjaan tidak memperkuat foundation Phase 1, jangan kerjakan tanpa instruksi eksplisit dari user.`
