# Phase 4 Task List

## Epic 1: Leave Master Data
- [ ] Buat model dan migration untuk `leave_types`.
- [ ] Buat model dan migration untuk `holidays`.
- [ ] Tambahkan field quota, paid/unpaid, dan carry-forward sederhana pada leave type.
- [ ] Buat halaman tenant admin untuk list dan form leave type.
- [ ] Buat halaman tenant admin untuk holiday calendar.

## Epic 2: Leave Balance Foundation
- [ ] Buat model dan migration untuk `leave_balances`.
- [ ] Buat model dan migration untuk `leave_balance_ledgers`.
- [ ] Tambahkan opening balance per employee dan leave type.
- [ ] Tambahkan mekanisme adjustment manual oleh HR admin.
- [ ] Ubah job accrual leave dari stub menjadi update balance minimum yang nyata.

## Epic 3: Leave Request Data Model
- [ ] Buat model dan migration untuk `leave_requests`.
- [ ] Tambahkan status `draft`, `submitted`, `approved`, `rejected`, `cancelled`.
- [ ] Tambahkan relasi employee, approver, dan leave type.
- [ ] Tambahkan helper untuk hitung `total_days` berdasarkan rentang tanggal.
- [ ] Tambahkan validasi agar request tidak melebihi saldo sesuai aturan minimum.

## Epic 4: Employee Leave Self-Service
- [ ] Buat halaman employee untuk melihat balance leave.
- [ ] Buat halaman/form submit leave request.
- [ ] Buat halaman histori leave request milik employee.
- [ ] Tambahkan aksi cancel untuk request yang belum diproses.
- [ ] Tampilkan state approved/rejected/cancelled secara jelas.

## Epic 5: Manager and HR Approval Inbox
- [ ] Buat halaman manager inbox untuk leave request direct report.
- [ ] Buat halaman HR monitoring untuk seluruh leave request tenant.
- [ ] Tambahkan aksi approve request.
- [ ] Tambahkan aksi reject request dengan review note.
- [ ] Tambahkan fallback approver bila employee tidak punya manager aktif.

## Epic 6: Leave and Attendance Integration
- [ ] Tandai hari leave approved agar tidak dianggap absent pada monitor attendance minimum.
- [ ] Sinkronkan perubahan status leave terhadap penggunaan balance.
- [ ] Pastikan leave unpaid dan paid tetap tersimpan dengan atribut yang jelas untuk phase payroll.

## Epic 7: Notifications and Audit
- [ ] Tambahkan audit log untuk adjustment saldo leave.
- [ ] Tambahkan audit log submit, approve, reject, dan cancel leave request.
- [ ] Tambahkan email/job notifikasi minimum untuk request submitted.
- [ ] Tambahkan email/job notifikasi minimum untuk request approved atau rejected.

## Epic 8: Seeders and Sample Data
- [ ] Tambahkan sample leave types tenant.
- [ ] Tambahkan sample holiday calendar.
- [ ] Tambahkan sample leave balances untuk tenant contoh.
- [ ] Tambahkan sample leave requests pending dan approved.

## Epic 9: Test Baseline
- [ ] Tambahkan feature test CRUD leave type.
- [ ] Tambahkan feature test CRUD holiday calendar.
- [ ] Tambahkan feature test adjustment leave balance.
- [ ] Tambahkan feature test submit leave request.
- [ ] Tambahkan feature test cancel leave request.
- [ ] Tambahkan feature test approve leave request.
- [ ] Tambahkan feature test reject leave request.
- [ ] Tambahkan feature test tenant isolation leave domain.
- [ ] Tambahkan feature test RBAC leave dan approval scope.
- [ ] Tambahkan smoke test self-service leave employee.
- [ ] Tambahkan smoke test manager approval inbox.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` dan `Epic 2` lebih dulu agar policy dan balance sudah jelas.
- [ ] Lanjutkan ke `Epic 3` dan `Epic 4` untuk flow request employee.
- [ ] Tambahkan `Epic 5` dan `Epic 6` setelah request dasar stabil.
- [ ] Tutup Phase 4 dengan `Epic 7`, `Epic 8`, dan `Epic 9`.
