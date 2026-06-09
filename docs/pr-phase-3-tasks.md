# Phase 3 Task List

## Epic 1: Work Schedule Foundation
- [x] Buat model dan migration untuk `work_schedules`.
- [x] Buat model dan migration untuk `shifts`.
- [x] Tambahkan konfigurasi workday, jam kerja default, dan `late_tolerance_minutes`.
- [x] Buat halaman tenant admin untuk mengelola work schedule tenant.
- [x] Buat validasi field minimum shift dan work schedule.

## Epic 2: Shift Assignment
- [x] Buat model dan migration untuk `shift_assignments`.
- [x] Tambahkan relasi `employee` ke shift assignment aktif.
- [x] Buat form assign shift ke employee.
- [x] Tambahkan `effective_start_date` dan `effective_end_date optional`.
- [x] Pastikan histori assignment tidak hilang saat shift employee berubah.

## Epic 3: Attendance Record Model
- [x] Buat model dan migration untuk `attendance_records`.
- [x] Tambahkan enum/status dasar: `present`, `late`, `absent`, `half_day`.
- [x] Tambahkan source attendance: `web`, `pwa`, `manual_adjustment`.
- [x] Tambahkan helper/service untuk resolve shift aktif employee pada tanggal tertentu.
- [x] Tambahkan helper/service untuk menghitung `late_minutes`.

## Epic 4: Employee Check-In/Check-Out
- [x] Buat halaman self-service attendance untuk employee.
- [x] Tampilkan status attendance hari ini.
- [x] Implementasikan aksi check-in.
- [x] Implementasikan aksi check-out.
- [x] Cegah check-in duplikat tanpa kondisi yang valid.
- [x] Tampilkan riwayat attendance pribadi minimum.
- [x] Hubungkan shortcut PWA ke flow attendance nyata.

## Epic 5: Attendance Monitor and Manual Adjustment
- [x] Buat halaman tenant admin attendance monitor.
- [x] Tambahkan filter berdasarkan tanggal.
- [x] Tambahkan filter berdasarkan status.
- [x] Tambahkan filter berdasarkan department.
- [x] Buat halaman/detail drawer untuk attendance record.
- [x] Tambahkan aksi manual adjustment terbatas untuk HR admin.
- [x] Simpan catatan alasan adjustment.

## Epic 6: Tenant RBAC for Attendance
- [x] Tambahkan policy/gate untuk attendance monitoring.
- [x] Tambahkan policy/gate untuk attendance adjustment.
- [x] Pastikan `employee` hanya bisa melihat record miliknya sendiri.
- [x] Pastikan `manager` hanya bisa melihat attendance direct report.
- [x] Pastikan `tenant_owner` dan `hr_admin` dapat mengelola attendance tenant.

## Epic 7: Audit and Operations
- [x] Tambahkan audit log untuk manual check-in/check-out dan adjustment.
- [x] Tambahkan scheduler/job baseline untuk auto-mark record yang belum check-out bila memang dibutuhkan.
- [x] Tambahkan notifikasi internal minimum atau flash state untuk hasil attendance action.
- [x] Tambahkan proteksi timezone agar attendance date konsisten terhadap timezone tenant.

## Epic 8: Seeders and Sample Data
- [x] Tambahkan sample work schedule tenant.
- [x] Tambahkan sample shifts.
- [x] Tambahkan sample shift assignment untuk tenant contoh.
- [x] Tambahkan sample attendance records agar dashboard attendance bisa diuji cepat.

## Epic 9: Test Baseline
- [x] Tambahkan feature test CRUD shift.
- [x] Tambahkan feature test assign shift ke employee.
- [x] Tambahkan feature test check-in employee.
- [x] Tambahkan feature test check-out employee.
- [x] Tambahkan feature test status late berdasarkan tolerance shift.
- [x] Tambahkan feature test tenant isolation untuk attendance domain.
- [x] Tambahkan feature test RBAC attendance.
- [x] Tambahkan smoke test self-service attendance employee.
- [x] Tambahkan smoke test attendance monitor tenant admin.

## Suggested Delivery Order
- [x] Selesaikan `Epic 1` dan `Epic 2` lebih dulu agar aturan schedule jelas.
- [x] Lanjutkan ke `Epic 3` dan `Epic 4` untuk flow attendance inti.
- [x] Tambahkan `Epic 5` dan `Epic 6` setelah record attendance stabil.
- [x] Tutup Phase 3 dengan `Epic 7`, `Epic 8`, dan `Epic 9`.
