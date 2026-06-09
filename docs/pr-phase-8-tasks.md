# Phase 8 Task List

## Epic 1: Performance Cycle Foundation
- [ ] Buat model dan migration untuk `performance_cycles`.
- [ ] Buat halaman list performance cycle.
- [ ] Buat form create/edit performance cycle.
- [ ] Tambahkan status `draft`, `open`, dan `closed`.
- [ ] Tambahkan validasi periode cycle.

## Epic 2: Goal Management
- [ ] Buat model dan migration untuk `goals`.
- [ ] Buat halaman list goal employee.
- [ ] Buat form create/edit goal minimum.
- [ ] Tambahkan status goal `draft`, `active`, dan `completed`.
- [ ] Tambahkan batas akses goal sesuai role minimum.

## Epic 3: Performance Review Data Model
- [ ] Buat model dan migration untuk `performance_reviews`.
- [ ] Tambahkan field self review, manager review, dan rating sederhana.
- [ ] Tambahkan status `draft`, `submitted`, `finalized`.
- [ ] Tambahkan helper untuk generate review per cycle bila dibutuhkan.
- [ ] Tambahkan relasi review ke employee dan manager.

## Epic 4: Review Workflow UI
- [ ] Buat halaman self review employee.
- [ ] Buat halaman manager review direct report.
- [ ] Tampilkan ringkasan goal terkait minimum pada review.
- [ ] Tambahkan aksi submit self review.
- [ ] Tambahkan aksi submit manager review.
- [ ] Tambahkan aksi finalize review.

## Epic 5: Calibration and History
- [ ] Buat model dan migration untuk `performance_calibration_notes`.
- [ ] Tambahkan internal note minimum untuk HR atau manager.
- [ ] Buat histori review final employee.
- [ ] Buat histori review direct report untuk manager.

## Epic 6: RBAC and Audit
- [ ] Tambahkan policy/gate untuk performance cycle management.
- [ ] Tambahkan policy/gate untuk self review dan manager review.
- [ ] Pastikan employee hanya bisa melihat review miliknya sendiri.
- [ ] Tambahkan audit log finalisasi review.
- [ ] Tambahkan audit log perubahan goal penting.

## Epic 7: Seeders and Sample Data
- [ ] Tambahkan sample performance cycle.
- [ ] Tambahkan sample goals.
- [ ] Tambahkan sample performance reviews.
- [ ] Tambahkan sample calibration notes.

## Epic 8: Test Baseline
- [ ] Tambahkan feature test CRUD performance cycle.
- [ ] Tambahkan feature test create goal.
- [ ] Tambahkan feature test submit self review.
- [ ] Tambahkan feature test submit manager review.
- [ ] Tambahkan feature test finalize review.
- [ ] Tambahkan feature test tenant isolation performance domain.
- [ ] Tambahkan feature test RBAC performance area.
- [ ] Tambahkan smoke test review cycle page.
- [ ] Tambahkan smoke test employee performance history page.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` dan `Epic 2` lebih dulu agar cycle dan goal siap.
- [ ] Lanjutkan ke `Epic 3` dan `Epic 4` untuk workflow appraisal inti.
- [ ] Tambahkan `Epic 5` dan `Epic 6` setelah review flow stabil.
- [ ] Tutup Phase 8 dengan `Epic 7` dan `Epic 8`.
