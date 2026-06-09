# Phase 6 Task List

## Epic 1: Approval Inbox Foundation
- [ ] Buat model dan migration untuk `approval_requests`.
- [ ] Buat halaman inbox approval untuk manager.
- [ ] Buat halaman monitoring approval untuk HR admin.
- [ ] Tambahkan filter berdasarkan tipe request dan status.
- [ ] Buat halaman histori request milik employee.

## Epic 2: Attendance Correction Request
- [ ] Buat model dan migration untuk `attendance_correction_requests`.
- [ ] Tambahkan form submit correction request dari attendance record.
- [ ] Simpan snapshot nilai attendance lama dan nilai usulan.
- [ ] Tambahkan aksi approve correction request.
- [ ] Tambahkan aksi reject correction request.

## Epic 3: Overtime Request Baseline
- [ ] Buat model dan migration untuk `overtime_requests`.
- [ ] Buat form submit overtime request oleh employee.
- [ ] Tambahkan field tanggal, durasi, dan alasan.
- [ ] Tambahkan aksi approve overtime request.
- [ ] Tambahkan aksi reject overtime request.

## Epic 4: Approval Effects and Data Updates
- [ ] Terapkan perubahan attendance hanya setelah correction request approved.
- [ ] Sinkronkan overtime approved ke summary operasional minimum.
- [ ] Tambahkan helper untuk resolve approver default dari manager chain.
- [ ] Tambahkan fallback HR approver bila manager tidak tersedia.

## Epic 5: Notification Center
- [ ] Buat model dan migration untuk `notifications`.
- [ ] Buat dropdown atau halaman list notifikasi in-app.
- [ ] Tambahkan unread/read state.
- [ ] Kirim notifikasi minimum saat request submitted.
- [ ] Kirim notifikasi minimum saat request approved atau rejected.

## Epic 6: RBAC and Audit
- [ ] Tambahkan policy/gate untuk approval inbox.
- [ ] Tambahkan policy/gate untuk attendance correction request.
- [ ] Tambahkan policy/gate untuk overtime request.
- [ ] Tambahkan audit log submit, approve, dan reject request.
- [ ] Pastikan employee hanya bisa melihat request miliknya sendiri.

## Epic 7: Operations and Reminders
- [ ] Tambahkan scheduler/job reminder untuk request pending minimum.
- [ ] Tambahkan status counters dasar untuk inbox approval.
- [ ] Tambahkan proteksi agar request yang sudah final tidak bisa di-review ulang sembarangan.

## Epic 8: Seeders and Sample Data
- [ ] Tambahkan sample attendance correction request.
- [ ] Tambahkan sample overtime request.
- [ ] Tambahkan sample notification in-app.
- [ ] Tambahkan sample approval inbox state untuk tenant contoh.

## Epic 9: Test Baseline
- [ ] Tambahkan feature test submit attendance correction request.
- [ ] Tambahkan feature test approve attendance correction request.
- [ ] Tambahkan feature test reject attendance correction request.
- [ ] Tambahkan feature test submit overtime request.
- [ ] Tambahkan feature test approve overtime request.
- [ ] Tambahkan feature test reject overtime request.
- [ ] Tambahkan feature test tenant isolation approval domain.
- [ ] Tambahkan feature test notification read/unread flow.
- [ ] Tambahkan smoke test approval inbox manager.
- [ ] Tambahkan smoke test request history employee.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` lebih dulu agar flow approval punya wadah yang jelas.
- [ ] Lanjutkan ke `Epic 2` dan `Epic 3` untuk request utama.
- [ ] Tambahkan `Epic 4`, `Epic 5`, dan `Epic 6` setelah approval inti stabil.
- [ ] Tutup Phase 6 dengan `Epic 7`, `Epic 8`, dan `Epic 9`.
