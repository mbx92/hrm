# Phase 2 Task List

## Epic 1: Company Profile
- [x] Buat model dan migration untuk company profile tenant.
- [x] Buat halaman tenant admin untuk melihat dan mengubah company profile.
- [x] Simpan timezone dan locale tenant melalui form profile perusahaan.
- [x] Tambahkan validasi field minimum company profile.
- [x] Tambahkan audit log saat company profile diubah.

## Epic 2: Organization Structure
- [x] Buat model dan migration untuk `branches`.
- [x] Buat model dan migration untuk `departments`.
- [x] Buat model dan migration untuk `positions`.
- [x] Tambahkan relasi tenant ke branch, department, dan position.
- [x] Buat halaman list branch.
- [x] Buat halaman list department.
- [x] Buat halaman list position.
- [x] Buat form create/edit untuk branch.
- [x] Buat form create/edit untuk department.
- [x] Buat form create/edit untuk position.
- [x] Tambahkan status aktif/nonaktif pada department dan position.
- [x] Tambahkan audit log untuk perubahan struktur organisasi.

## Epic 3: Employee Data Model
- [x] Perluas schema `employees` dengan field profile dan relasi organisasi yang dibutuhkan.
- [x] Tambahkan relasi `branch_id`, `department_id`, dan `position_id` pada employee.
- [x] Tambahkan email dan phone optional pada employee.
- [x] Tambahkan mekanisme archive employee tanpa hard delete.
- [x] Tambahkan scope/filter helper untuk employee by tenant, status, dan department.

## Epic 4: Employee Management UI
- [x] Buat halaman employee directory tenant admin.
- [x] Tambahkan search employee berdasarkan nama atau employee code.
- [x] Tambahkan filter employee berdasarkan status.
- [x] Tambahkan filter employee berdasarkan department.
- [x] Buat halaman detail employee.
- [x] Buat form create employee.
- [x] Buat form edit employee.
- [x] Tambahkan aksi archive employee.
- [x] Tampilkan relasi manager bawahan pada detail employee minimum.

## Epic 5: Tenant RBAC for HR
- [x] Tambahkan policy/gate untuk company profile management.
- [x] Tambahkan policy/gate untuk organization management.
- [x] Tambahkan policy/gate untuk employee management.
- [x] Pastikan `tenant_owner` dan `hr_admin` bisa kelola data HR inti.
- [x] Pastikan `manager` hanya mendapat akses sesuai scope Phase 2.
- [x] Pastikan `employee` tidak bisa membuka employee directory admin.

## Epic 6: Employee Self-Service
- [x] Buat halaman profil self-service untuk employee.
- [x] Tampilkan data personal minimum yang aman ditampilkan.
- [x] Tampilkan data pekerjaan minimum: employee code, department, position, manager, status kerja.
- [x] Pastikan employee hanya dapat mengakses record miliknya sendiri.

## Epic 7: Seeders and Sample Data
- [x] Tambahkan sample company profile tenant.
- [x] Tambahkan sample branch.
- [x] Tambahkan sample department.
- [x] Tambahkan sample position.
- [x] Tambahkan sample employees untuk tenant contoh.
- [x] Tambahkan sample manager-reporting line.

## Epic 8: Audit and Operations
- [x] Tambahkan audit log create employee.
- [x] Tambahkan audit log update employee.
- [x] Tambahkan audit log archive employee.
- [x] Tambahkan audit log create/update organization entities.
- [x] Tambahkan reminder stub yang memanfaatkan `contract_end_date` employee nyata dari data Phase 2.

## Epic 9: Test Baseline
- [x] Tambahkan feature test update company profile tenant.
- [x] Tambahkan feature test CRUD branch.
- [x] Tambahkan feature test CRUD department.
- [x] Tambahkan feature test CRUD position.
- [x] Tambahkan feature test create employee.
- [x] Tambahkan feature test update employee.
- [x] Tambahkan feature test archive employee.
- [x] Tambahkan feature test tenant isolation untuk employee dan organization tables.
- [x] Tambahkan feature test RBAC tenant HR area.
- [x] Tambahkan smoke test employee directory tenant admin.
- [x] Tambahkan smoke test employee self-service profile.

## Suggested Delivery Order
- [x] Selesaikan `Epic 1` dan `Epic 2` lebih dulu sebagai fondasi master data.
- [x] Lanjutkan ke `Epic 3` dan `Epic 4` untuk employee directory.
- [x] Tambahkan `Epic 5` dan `Epic 6` setelah flow data utama stabil.
- [x] Lengkapi `Epic 7`, `Epic 8`, dan `Epic 9` sebelum menutup PR Phase 2.
