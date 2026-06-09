# Phase 5 Task List

## Epic 1: Compensation Foundation
- [ ] Buat model dan migration untuk `compensation_profiles`.
- [ ] Buat model dan migration untuk `payroll_components`.
- [ ] Tambahkan field base salary dan informasi bank minimum optional.
- [ ] Buat halaman tenant admin untuk list dan form compensation profile.
- [ ] Buat halaman tenant admin untuk earning dan deduction components.

## Epic 2: Payroll Period and Input Model
- [ ] Buat model dan migration untuk `payroll_periods`.
- [ ] Buat model dan migration untuk `payroll_runs`.
- [ ] Buat model dan migration untuk `payroll_run_items`.
- [ ] Definisikan status payroll period: `open`, `locked`, `processed`, `finalized`.
- [ ] Tambahkan helper/service untuk menarik summary attendance dan unpaid leave ke input payroll minimum.

## Epic 3: Payroll Calculation Baseline
- [ ] Implementasikan generator payroll run per employee aktif.
- [ ] Hitung gross pay baseline dari base salary dan recurring earning minimum.
- [ ] Hitung deduction total dari unpaid leave impact dan deduction components minimum.
- [ ] Hitung net pay.
- [ ] Simpan snapshot item payroll agar hasil final tidak berubah saat data sumber berubah.

## Epic 4: Payroll Operations UI
- [ ] Buat halaman payroll periods list.
- [ ] Buat form open payroll period baru.
- [ ] Buat halaman detail payroll period.
- [ ] Tampilkan daftar payroll run per employee.
- [ ] Tambahkan aksi process payroll period.
- [ ] Tambahkan aksi finalize payroll period.
- [ ] Tampilkan warning yang jelas saat payroll sudah finalized.

## Epic 5: Manual Adjustments and Review
- [ ] Tambahkan form manual allowance per employee.
- [ ] Tambahkan form manual deduction per employee.
- [ ] Simpan catatan alasan adjustment payroll.
- [ ] Tampilkan ringkasan gross, deduction, dan net pay sebelum finalisasi.

## Epic 6: Payslip Self-Service and Export
- [ ] Buat model dan migration untuk `payslips`.
- [ ] Buat halaman self-service payslip employee.
- [ ] Buat histori payslip minimum untuk employee.
- [ ] Buat export CSV payroll summary per period.
- [ ] Pastikan hanya payroll final yang bisa terlihat di self-service payslip.

## Epic 7: RBAC, Audit, and Security
- [ ] Tambahkan policy/gate untuk compensation management.
- [ ] Tambahkan policy/gate untuk payroll processing.
- [ ] Tambahkan policy/gate untuk payslip viewing.
- [ ] Tambahkan audit log update compensation profile.
- [ ] Tambahkan audit log process dan finalize payroll.
- [ ] Pastikan `employee` tidak bisa melihat payroll data selain payslip miliknya sendiri.

## Epic 8: Seeders and Sample Data
- [ ] Tambahkan sample compensation profiles untuk tenant contoh.
- [ ] Tambahkan sample payroll components.
- [ ] Tambahkan sample payroll period.
- [ ] Tambahkan sample payroll run finalized.
- [ ] Tambahkan sample payslip untuk akun employee contoh.

## Epic 9: Test Baseline
- [ ] Tambahkan feature test CRUD compensation profile.
- [ ] Tambahkan feature test CRUD payroll component.
- [ ] Tambahkan feature test create payroll period.
- [ ] Tambahkan feature test generate payroll run.
- [ ] Tambahkan feature test manual adjustment payroll.
- [ ] Tambahkan feature test finalize payroll period.
- [ ] Tambahkan feature test payslip access self-service.
- [ ] Tambahkan feature test tenant isolation payroll domain.
- [ ] Tambahkan feature test RBAC payroll area.
- [ ] Tambahkan smoke test payroll run tenant admin.
- [ ] Tambahkan smoke test payslip employee.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` dan `Epic 2` lebih dulu agar input payroll stabil.
- [ ] Lanjutkan ke `Epic 3` dan `Epic 4` untuk payroll run inti.
- [ ] Tambahkan `Epic 5` dan `Epic 6` setelah calculation baseline valid.
- [ ] Tutup Phase 5 dengan `Epic 7`, `Epic 8`, dan `Epic 9`.
