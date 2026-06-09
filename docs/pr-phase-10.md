# PR Phase 10: Reporting, Analytics, Compliance Export, and Operational Insights

## Summary
Phase 10 fokus pada reporting dan operational insights di atas seluruh domain yang sudah dibangun. PR ini mencakup dashboard laporan tenant, filter dan export minimum untuk HR dan owner, compliance export dasar, serta insight operasional yang membantu tenant memahami kondisi workforce tanpa membangun BI platform kompleks.

## Goals
- Menyediakan laporan yang benar-benar membantu tenant menjalankan operasi HR.
- Menyatukan data lintas attendance, leave, payroll, employee, dan lifecycle dalam insight minimum.
- Menyediakan export dasar untuk kebutuhan audit atau compliance internal.
- Menutup roadmap awal dengan reporting yang praktis dan tidak berlebihan.

## In Scope
- Reporting dashboard tenant:
  - headcount summary
  - active vs inactive employee
  - attendance summary minimum
  - leave summary minimum
  - payroll summary minimum
- Report pages minimum:
  - employee status report
  - attendance summary report
  - leave usage report
  - payroll summary report
  - offboarding summary report
- Filter minimum:
  - date range
  - department
  - branch
  - status
- Export baseline:
  - CSV export
  - compliance-style basic export untuk data employee dan payroll summary
- Saved views minimum optional:
  - preset filter sederhana bila scope memungkinkan
- Access scope:
  - tenant owner dan HR admin dapat melihat seluruh report tenant
  - manager hanya melihat area report yang relevan minimum

## Out of Scope
- BI dashboard real-time kompleks
- Custom report builder bebas
- Multi-tenant analytics untuk customer tenant
- AI insight generation
- External warehouse integration
- Spreadsheet live sync
- Regulatory filing otomatis
- Cross-product benchmark analytics

## Deliverables
### 1. Reporting Dashboard
- Tenant owner dan HR admin dapat membuka dashboard laporan ringkas.
- Dashboard menampilkan KPI minimum dari modul inti.

### 2. Operational Reports
- Tersedia report terpisah untuk employee, attendance, leave, payroll, dan offboarding.
- Report mendukung filter dasar yang konsisten.

### 3. Export Baseline
- User yang berwenang dapat mengekspor CSV minimum dari report utama.
- Export basic untuk audit internal dapat dihasilkan tanpa manipulasi data manual yang berlebihan.

### 4. Data Contracts
- `ReportExport`: `tenant_id`, `requested_by`, `report_type`, `filters`, `file_path optional`, `status`, `generated_at optional`
- `SavedReportView optional`: `tenant_id`, `user_id`, `report_type`, `name`, `filters`

## Implementation Notes
- Reporting sebaiknya menggunakan query yang jelas dan stabil, bukan abstraction analytics generik yang terlalu dini.
- Export dapat diproses async bila ukuran data mulai membesar.
- Manager scope harus konsisten dengan boundary organisasi yang sudah ada.
- Fokus ke laporan yang benar-benar muncul dari modul yang sudah dibangun; jangan menambah report fiktif yang tidak punya data kuat.

## Acceptance Criteria
- Tenant owner atau HR admin dapat membuka dashboard reporting minimum.
- Report employee, attendance, leave, payroll, dan offboarding tersedia.
- Filter dasar pada report berjalan konsisten.
- Export CSV minimum tersedia untuk report utama.
- Manager hanya melihat report yang sesuai scope minimum.

## Test Plan
- Feature test report employee summary.
- Feature test report attendance summary.
- Feature test report leave usage.
- Feature test report payroll summary.
- Feature test CSV export baseline.
- Feature test tenant isolation reporting domain.
- Feature test RBAC reporting area.
- Smoke test reporting dashboard tenant.
- Smoke test payroll summary report page.

## Risks / Notes
- Reporting mudah menjadi mahal dari sisi query dan scope data. Phase ini harus fokus pada ringkasan yang benar-benar penting.
- Export payroll dan employee data menyentuh data sensitif; akses dan logging request export harus diperhatikan.
- Insight yang baik lahir dari data yang sudah stabil; jika modul sebelumnya belum konsisten, report akan menampilkan noise.

## Phase 10 Definition of Done
- Reporting dashboard tenant tersedia.
- Report operasional utama tersedia.
- Export CSV minimum tersedia.
- Compliance-style basic export tersedia bila dibutuhkan tenant.
- RBAC reporting dan audit export tersedia.
- Test baseline Phase 10 lulus.
