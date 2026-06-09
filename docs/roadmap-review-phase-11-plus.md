# Roadmap Review and Phase 11+ Proposal

## Ringkasan
Roadmap `Phase 1` sampai `Phase 10` sudah mencakup domain HR SaaS inti dengan urutan yang masuk akal: foundation, core HR, attendance, leave, payroll, approval extension, recruitment, performance, asset/offboarding, lalu reporting.

Secara produk, roadmap ini sudah cukup sebagai `MVP+` sampai `operational baseline`. Tidak wajib menambah phase baru bila target saat ini adalah:

- demo internal
- validasi arsitektur multi-tenant
- tenant pilot awal
- proving core HR workflow

Namun, bila targetnya adalah tenant go-live yang lebih serius, ada beberapa gap yang sebaiknya:

- dimasukkan ke phase yang sudah ada, atau
- dijadikan `Phase 11+` setelah reporting selesai

## Penilaian Roadmap Saat Ini

### Yang Sudah Kuat
- Urutan domain utama sudah logis.
- Dependency antar modul relatif sehat:
  - employee lebih dulu
  - attendance dan leave lebih dulu
  - payroll sesudahnya
  - reporting di akhir
- Scope tiap phase cukup disiplin dan tidak terlalu enterprise dari awal.

### Gap yang Belum Tertutup
- onboarding tenant secara massal masih lemah
- integration surface belum ada
- security/compliance operasional belum jadi fase tersendiri
- admin/billing automation untuk SaaS platform masih minimum
- data retention, backup, dan restore belum terlihat
- public API, webhook, dan ecosystem integration belum ada

## Rekomendasi: Tambahan di Roadmap yang Ada

### 1. Tambahkan Bulk Import Lebih Awal
Fitur ini sebaiknya tidak menunggu phase akhir karena tenant HR biasanya ingin memulai dengan impor data, bukan input satu per satu.

Disarankan masuk ke `Phase 2` atau jadi `Phase 2.5`:

- import CSV employee
- import department, branch, dan position
- error row reporting
- dry run / preview import
- duplicate detection minimum

Alasan:
- ini mempercepat onboarding tenant
- attendance, leave, dan payroll akan jauh lebih mudah diadopsi bila master data bisa diimpor

### 2. Tambahkan Tenant Settings yang Lebih Eksplisit
Beberapa setting tersebar implisit di roadmap, tetapi belum menjadi area produk yang jelas.

Sebaiknya diperjelas dalam `Phase 2` sampai `Phase 4`:

- timezone tenant
- locale tenant
- date/time format
- company policy defaults minimum
- attendance policy defaults
- leave policy defaults

Alasan:
- banyak perilaku operasional bergantung pada setting ini
- mengurangi hardcode saat phase attendance, leave, dan payroll mulai aktif

### 3. Tambahkan Audit and Compliance Hardening
Audit log dasar sudah ada, tapi belum ada hardening operasional yang cukup untuk data HR sensitif.

Sebaiknya ditambahkan lintas phase atau dijadikan phase khusus sesudah reporting:

- audit log viewer yang bisa dicari
- masking data sensitif minimum
- export access logging
- retention policy dasar
- soft delete / archive policy yang konsisten

## Rekomendasi Phase Baru

## Phase 11: Integration, Import/Export, and Ecosystem Readiness

### Tujuan
- Membuat aplikasi siap terhubung dengan sistem lain.
- Mengurangi friksi onboarding tenant baru.
- Menyediakan surface integrasi tanpa membangun marketplace kompleks.

### In Scope
- bulk import employee dan master organization
- template CSV dan error report import
- webhook baseline untuk event penting:
  - employee created
  - leave approved
  - payroll finalized
- API read/write minimum untuk domain inti yang paling aman
- API token atau personal access token baseline
- export terjadwal minimum bila dibutuhkan

### Out of Scope
- integration marketplace penuh
- iPaaS builder
- SOAP/legacy connector kompleks
- bidirectional sync engine generik

### Kenapa Phase Ini Penting
- tenant enterprise ringan hampir selalu meminta impor data
- integrasi adalah langkah natural setelah reporting
- ini membuka jalan ke payroll/accounting/ERP connector nanti

## Phase 12: Security, Compliance Operations, and Data Governance

### Tujuan
- Menambah kepercayaan operasional untuk data HR yang sensitif.
- Menyiapkan sistem untuk tenant yang lebih serius secara compliance.

### In Scope
- audit log viewer
- export request review/logging yang lebih kuat
- PII masking minimum di UI tertentu
- session management dan device/session visibility
- retention policy dasar untuk dokumen dan export
- backup/restore process documentation minimum
- data deletion workflow minimum untuk tenant offboarding

### Out of Scope
- SOC 2 program penuh
- ISO certification workflow
- DLP enterprise
- legal discovery tooling

### Kenapa Phase Ini Penting
- HR data cepat masuk ke area sensitif
- setelah reporting dan export tersedia, kontrol akses dan governance jadi lebih penting

## Phase 13: Platform Operations, Billing Automation, and Support Tooling

### Tujuan
- Memperkuat sisi SaaS platform, bukan hanya modul tenant.
- Mengurangi kerja manual tim operator internal.

### In Scope
- billing automation baseline
- invoice reminder yang benar-benar operasional
- subscription lifecycle management yang lebih lengkap
- tenant suspension/reactivation flow
- support/admin impersonation dengan audit ketat
- internal support notes minimum
- plan feature flag baseline

### Out of Scope
- full finance suite
- metered billing kompleks
- customer success platform

### Kenapa Phase Ini Penting
- saat tenant bertambah, beban operasional platform ikut naik
- ini membuat sisi SaaS-nya matang, bukan hanya aplikasi HR-nya

## Yang Tidak Perlu Dipaksa Ditambah Sekarang
- AI assistant untuk HR
- custom workflow builder generik
- custom report builder bebas
- mobile native app penuh
- realtime analytics kompleks
- public marketplace integration

Alasan:
- fitur-fitur ini mahal
- dependency produk dan UX-nya tinggi
- belum perlu sebelum modul inti dan operasional platform stabil

## Rekomendasi Prioritas Praktis

### Jika targetnya MVP cepat
Tetap berhenti di `Phase 10`, tetapi tambahkan:

- bulk import ke sekitar `Phase 2`
- tenant settings lebih eksplisit
- audit/export hardening minimum

### Jika targetnya siap pilot tenant nyata
Tambahkan:

- `Phase 11` Integration, Import/Export, and Ecosystem Readiness
- `Phase 12` Security, Compliance Operations, and Data Governance

### Jika targetnya siap scale sebagai SaaS
Tambahkan juga:

- `Phase 13` Platform Operations, Billing Automation, and Support Tooling

## Kesimpulan
Roadmap sekarang tidak salah dan tidak terasa kurang untuk `core HR product roadmap`.

Yang paling layak ditambahkan adalah:

- bulk import lebih awal
- integration phase
- security/compliance hardening
- platform operations/billing automation

Kalau harus memilih yang paling penting, urutannya:

1. bulk import
2. integration/API/webhook
3. security/compliance operations
4. platform operations dan billing automation
