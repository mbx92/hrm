# PR Phase 5: Compensation, Payroll Run, and Payslip Baseline

## Summary
Phase 5 fokus pada payroll baseline yang realistis di atas data employee, attendance, dan leave dari fase sebelumnya. PR ini mencakup compensation profile employee, payroll period, payroll input minimum, payroll run bulanan, manual adjustment payroll, payslip self-service, serta export/report operasional dasar untuk HR dan tenant owner.

## Goals
- Menjadikan tenant dapat memproses payroll bulanan dasar di dalam aplikasi.
- Menyediakan struktur compensation yang stabil dan dapat diaudit.
- Menghubungkan attendance dan leave ke payroll sebagai input minimum, tanpa membangun payroll engine yang terlalu kompleks.
- Menyediakan payslip dan laporan payroll dasar untuk operasional tenant.

## In Scope
- Compensation profile employee:
  - base salary
  - payment type `monthly`
  - payroll start date
  - bank/account info minimum optional
- Payroll master data:
  - earning component
  - deduction component
  - taxable flag placeholder
  - recurring vs one-time flag
- Payroll period:
  - open
  - lock input
  - process
  - finalize
- Payroll input minimum:
  - attendance summary
  - unpaid leave impact
  - manual allowance
  - manual deduction
- Payroll run baseline:
  - generate payroll items per employee
  - gross pay
  - deduction total
  - net pay
- Payslip self-service:
  - employee dapat melihat payslip final
  - employee dapat melihat histori payroll slip minimum
- Payroll report/export baseline:
  - payroll summary per period
  - export CSV dasar
- Audit log untuk perubahan compensation dan finalisasi payroll.

## Out of Scope
- Tax engine compliance penuh
- BPJS atau statutory engine penuh
- Multi-country payroll
- Bank transfer integration
- Accounting integration
- Expense reimbursement
- Loan/cooperative deduction kompleks
- Retro payroll kompleks
- Multi-currency payroll
- Bonus engine kompleks
- Payroll approval matrix generik

## Deliverables
### 1. Compensation Master
- Tenant admin atau HR admin dapat mengatur compensation profile employee.
- Tenant memiliki komponen earning dan deduction dasar yang bisa dipakai payroll.

### 2. Payroll Period and Inputs
- Tenant dapat membuka payroll period.
- Payroll period dapat menarik input dasar dari attendance dan leave.
- HR admin dapat menambahkan adjustment manual per employee.

### 3. Payroll Run
- Tenant dapat memproses payroll run bulanan.
- Sistem menghasilkan item payroll per employee dengan gross, deduction, dan net pay.
- Payroll run dapat difinalisasi dan dikunci dari edit biasa.

### 4. Payslip and Reporting
- Employee dapat melihat payslip final miliknya sendiri.
- HR admin dapat melihat payroll summary per period.
- Tenant dapat mengekspor payroll summary minimum.

### 5. Data Contracts
- `CompensationProfile`: `tenant_id`, `employee_id`, `base_salary`, `payment_type`, `payroll_start_date`, `bank_name optional`, `bank_account_name optional`, `bank_account_number optional`, `is_active`
- `PayrollComponent`: `tenant_id`, `name`, `code`, `type`, `calculation_method`, `is_taxable`, `is_recurring`, `is_active`
- `PayrollPeriod`: `tenant_id`, `name`, `period_start`, `period_end`, `status`, `processed_at optional`, `finalized_at optional`
- `PayrollRun`: `tenant_id`, `payroll_period_id`, `employee_id`, `attendance_days optional`, `paid_leave_days optional`, `unpaid_leave_days optional`, `gross_pay`, `deduction_total`, `net_pay`, `status`
- `PayrollRunItem`: `tenant_id`, `payroll_run_id`, `payroll_component_id optional`, `name`, `type`, `amount`, `source`, `notes optional`
- `Payslip`: `tenant_id`, `employee_id`, `payroll_run_id`, `issued_at`, `period_label`, `gross_pay`, `deduction_total`, `net_pay`

## Implementation Notes
- Payroll phase ini harus diposisikan sebagai baseline operasional, bukan mesin payroll compliance penuh.
- Gunakan hasil attendance dan leave sebagai input ringkas, bukan membangun formula payroll generik tanpa batas.
- Finalisasi payroll sebaiknya mengunci snapshot data run agar histori payslip tidak berubah ketika data attendance atau leave masa lalu diperbaiki.
- Gunakan feature flag plan bila payroll hanya tersedia untuk tier tertentu.
- Jika tenant membutuhkan statutory logic khusus, sediakan field/fondasi yang aman tetapi jangan memaksakan engine kompleks pada phase ini.

## Acceptance Criteria
- HR admin dapat membuat compensation profile employee aktif.
- HR admin dapat membuat payroll period baru.
- Payroll period dapat menghasilkan payroll run untuk employee aktif yang memenuhi syarat.
- HR admin dapat menambahkan adjustment manual allowance atau deduction.
- Payroll run menampilkan gross pay, total deduction, dan net pay.
- Payroll final yang selesai tidak bisa diubah sembarangan tanpa flow khusus.
- Employee hanya dapat melihat payslip miliknya sendiri.
- Export payroll summary minimum tersedia untuk tenant.

## Test Plan
- Feature test CRUD compensation profile.
- Feature test CRUD payroll component.
- Feature test create payroll period.
- Feature test generate payroll run.
- Feature test manual adjustment payroll item.
- Feature test finalize payroll run.
- Feature test payslip self-service access.
- Feature test tenant isolation payroll domain.
- Feature test RBAC payroll:
  - `hr_admin` kelola payroll
  - `tenant_owner` dapat melihat summary final
  - `employee` hanya melihat payslip sendiri
- Smoke test payroll run page tenant admin.
- Smoke test payslip page employee.

## Risks / Notes
- Payroll adalah domain sensitif; snapshot dan auditability lebih penting daripada fleksibilitas formula yang berlebihan di fase awal.
- Integrasi dengan attendance dan leave harus jelas batasnya agar payroll tidak bergantung pada perhitungan yang belum matang.
- Hindari janji compliance otomatis sebelum requirement negara, pajak, dan statutory benar-benar diputuskan.

## Phase 5 Definition of Done
- Compensation profile employee tersedia.
- Payroll component dan payroll period tersedia.
- Payroll run bulanan baseline berjalan.
- Payslip self-service tersedia.
- Payroll summary/export minimum tersedia.
- Audit log perubahan payroll sensitif tersedia.
- Test baseline Phase 5 lulus.
