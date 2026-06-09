# PR Phase 2: Core HR, Organization, and Employee Directory

## Summary
Phase 2 fokus pada modul HR inti di atas fondasi Phase 1. PR ini mencakup master data perusahaan, struktur organisasi, employee directory, employee lifecycle dasar, relasi atasan-bawahan, dan portal self-service minimum untuk profil karyawan.

## Goals
- Menyediakan data HR inti yang benar-benar bisa dipakai tenant.
- Menjadikan tenant admin dapat mengelola company profile, department, position, dan employee.
- Menyediakan employee self-service dasar untuk melihat profil dan status kerja.
- Menyiapkan pondasi data yang dibutuhkan modul attendance, leave, dan approval di fase berikutnya.

## In Scope
- Company profile tenant:
  - nama perusahaan
  - legal/company info minimum
  - alamat
  - timezone
  - locale
- Organization structure:
  - branch dasar
  - department
  - position/job title
- Employee management:
  - create, update, view, archive employee
  - employee code
  - employment type `permanent` / `contract`
  - employment status `active`, `inactive`, `probation`, `terminated`
  - join date
  - contract end date
  - manager assignment
  - link employee ke user account bila ada
- Employee directory:
  - list
  - detail
  - filter dasar
  - search dasar
- Employee self-service baseline:
  - lihat profil sendiri
  - lihat informasi pekerjaan sendiri
  - lihat manager sendiri
- RBAC tenant area:
  - `tenant_owner` dan `hr_admin` bisa kelola master data HR
  - `manager` bisa melihat direktori sesuai batas yang ditetapkan Phase 2
  - `employee` hanya bisa melihat profil sendiri
- Audit log untuk perubahan data employee sensitif.
- Seeder/sample data tambahan untuk struktur organisasi dan employee.

## Out of Scope
- Attendance clock-in/out operasional
- Shift management penuh
- Leave request operasional
- Approval workflow penuh
- Payroll
- Recruitment
- Appraisal
- Asset management
- Dokumen employee upload workflow penuh
- Role/permission builder dinamis
- Import massal CSV employee

## Deliverables
### 1. Company and Organization Setup
- Tenant admin dapat mengelola company profile.
- Tenant admin dapat membuat dan mengubah branch, department, dan position dasar.

### 2. Employee Directory
- Halaman daftar karyawan tenant dengan pencarian dan filter minimum.
- Halaman detail employee.
- Form create/edit employee untuk tenant admin dan HR admin.

### 3. Employee Lifecycle Baseline
- Status kerja dan tipe kerja tersimpan konsisten.
- Employee bisa di-archive tanpa menghapus data historis.
- Employee contract end date tersedia untuk worker kontrak.
- Relasi manager bawahan berfungsi.

### 4. Self-Service Profile
- Employee dapat membuka halaman profil sendiri.
- Informasi profil menampilkan data dasar personal dan pekerjaan yang relevan untuk Phase 2.

### 5. Data Contracts
- `CompanyProfile`: `tenant_id`, `company_name`, `legal_name optional`, `email optional`, `phone optional`, `address optional`, `timezone`, `locale`
- `Branch`: `tenant_id`, `name`, `code optional`, `address optional`, `is_head_office`
- `Department`: `tenant_id`, `name`, `code optional`, `branch_id optional`, `manager_employee_id optional`, `is_active`
- `Position`: `tenant_id`, `name`, `code optional`, `department_id optional`, `is_active`
- `Employee`: `tenant_id`, `user_id optional`, `employee_code`, `full_name`, `email optional`, `phone optional`, `employment_status`, `employment_type`, `manager_id optional`, `branch_id optional`, `department_id optional`, `position_id optional`, `join_date`, `contract_end_date optional`

## Implementation Notes
- Tetap gunakan `shared tables + tenant_id`.
- Data HR master harus konsisten di tenant boundary dan wajib scoped oleh tenant context.
- Gunakan bounded context ringan tambahan:
  - `HR`
  - `Organization`
- Jangan menambahkan general-purpose workflow engine untuk approval pada Phase 2.
- Employee archive sebaiknya berbasis status/flag, bukan hard delete.
- Jika user account employee belum dibuat, employee record tetap harus bisa berdiri sendiri.

## Acceptance Criteria
- Tenant admin dapat menyimpan company profile tenant.
- Tenant admin dapat membuat branch, department, dan position.
- Tenant admin dapat membuat employee baru dan menetapkan manager.
- Employee list dapat difilter minimal berdasarkan status dan department.
- Employee detail menampilkan struktur kerja yang benar.
- Employee login hanya bisa melihat profilnya sendiri.
- Audit log tercatat untuk create/update/archive employee.

## Test Plan
- Feature test company profile update tenant.
- Feature test CRUD branch, department, dan position.
- Feature test employee create/update/archive.
- Feature test tenant isolation untuk seluruh master data HR.
- Feature test RBAC:
  - `hr_admin` bisa kelola employee
  - `manager` tidak bisa mengubah master data jika tidak diberi hak
  - `employee` hanya melihat profil sendiri
- Smoke test employee directory tenant admin.
- Smoke test employee self-service profile.

## Risks / Notes
- Employee dan user account harus tetap dipisah rapi agar onboarding karyawan tidak mengharuskan akun login langsung.
- Struktur organisasi perlu cukup sederhana untuk Phase 2; jangan membangun org chart kompleks dulu.
- Kualitas scoping tenant pada employee directory harus dijaga ketat karena mulai masuk data operasional yang sensitif.

## Phase 2 Definition of Done
- Company profile, branch, department, dan position tersedia.
- Employee directory tenant berjalan.
- Employee lifecycle dasar berjalan.
- Self-service profile dasar tersedia.
- Audit log employee sensitif tersedia.
- Test baseline Phase 2 lulus.
