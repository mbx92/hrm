# Phase 10 Task List

## Epic 1: Reporting Dashboard Foundation
- [ ] Buat halaman dashboard reporting tenant.
- [ ] Tambahkan headcount summary.
- [ ] Tambahkan active vs inactive employee summary.
- [ ] Tambahkan attendance summary minimum.
- [ ] Tambahkan leave summary minimum.
- [ ] Tambahkan payroll summary minimum.

## Epic 2: Employee and Attendance Reports
- [ ] Buat halaman employee status report.
- [ ] Buat halaman attendance summary report.
- [ ] Tambahkan filter dasar date range, department, branch, dan status.
- [ ] Tambahkan metric cards minimum untuk masing-masing report.
- [ ] Tambahkan table result minimum yang dapat dibaca cepat.

## Epic 3: Leave and Payroll Reports
- [ ] Buat halaman leave usage report.
- [ ] Buat halaman payroll summary report.
- [ ] Tambahkan total usage, balance, dan trend minimum bila datanya cukup.
- [ ] Tambahkan export CSV untuk leave dan payroll report.

## Epic 4: Lifecycle Reports
- [ ] Buat halaman offboarding summary report.
- [ ] Tambahkan report employee joiner/leaver minimum bila dibutuhkan.
- [ ] Tambahkan filter status dan periode untuk lifecycle report.

## Epic 5: Export Infrastructure
- [ ] Buat model dan migration untuk `report_exports` bila dipakai.
- [ ] Implementasikan generator CSV minimum untuk report utama.
- [ ] Tambahkan logging request export.
- [ ] Gunakan queue untuk export bila ukuran data cukup besar.

## Epic 6: Optional Saved Views
- [ ] Buat model dan migration untuk `saved_report_views` bila scope dipilih.
- [ ] Tambahkan simpan preset filter sederhana untuk report penting.
- [ ] Tambahkan load preset filter oleh user pembuatnya.

## Epic 7: RBAC and Audit
- [ ] Tambahkan policy/gate untuk reporting dashboard.
- [ ] Tambahkan policy/gate untuk export report.
- [ ] Pastikan manager scope report dibatasi minimum.
- [ ] Tambahkan audit log request export sensitif.

## Epic 8: Seeders and Sample Data
- [ ] Tambahkan sample reporting dataset yang cukup untuk demo report utama.
- [ ] Tambahkan sample export record.
- [ ] Tambahkan sample saved views bila fitur ini dipakai.

## Epic 9: Test Baseline
- [ ] Tambahkan feature test report employee summary.
- [ ] Tambahkan feature test report attendance summary.
- [ ] Tambahkan feature test report leave usage.
- [ ] Tambahkan feature test report payroll summary.
- [ ] Tambahkan feature test export CSV report utama.
- [ ] Tambahkan feature test tenant isolation reporting domain.
- [ ] Tambahkan feature test RBAC reporting area.
- [ ] Tambahkan smoke test reporting dashboard tenant.
- [ ] Tambahkan smoke test payroll summary report page.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1`, `Epic 2`, dan `Epic 3` lebih dulu agar dashboard dan report utama tersedia.
- [ ] Lanjutkan ke `Epic 4` dan `Epic 5` untuk lifecycle report dan export baseline.
- [ ] Tambahkan `Epic 6` dan `Epic 7` bila report inti sudah stabil.
- [ ] Tutup Phase 10 dengan `Epic 8` dan `Epic 9`.
