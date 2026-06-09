# PR Phase 3: Attendance, Work Schedule, and Timesheet Baseline

## Summary
Phase 3 fokus pada attendance operasional pertama di atas fondasi Phase 2. PR ini mencakup work calendar dasar, shift master sederhana, penugasan shift ke employee, clock-in/clock-out via web/PWA, attendance log harian, manual adjustment terbatas oleh HR admin, dan timesheet/monitoring baseline untuk admin dan manager.

## Goals
- Menjadikan employee bisa benar-benar melakukan absensi harian dari aplikasi.
- Menyediakan master schedule minimum agar attendance tidak berdiri sendiri tanpa konteks jam kerja.
- Menyediakan monitoring attendance untuk tenant admin, HR admin, dan manager.
- Menyiapkan data attendance yang stabil untuk phase leave, approval, dan payroll berikutnya.

## In Scope
- Work schedule baseline:
  - workday per tenant
  - jam kerja default tenant
  - tolerance keterlambatan dasar
- Shift master sederhana:
  - nama shift
  - check-in window
  - start time
  - end time
  - break summary minimum
  - status aktif/nonaktif
- Shift assignment:
  - assign employee ke shift default
  - assignment efektif per tanggal
- Attendance record:
  - clock-in
  - clock-out
  - source `web` / `pwa` / `manual_adjustment`
  - status dasar `present`, `late`, `absent`, `half_day`
  - catatan manual adjustment
- Employee self-service attendance:
  - tombol check-in/check-out
  - status attendance hari ini
  - riwayat attendance pribadi minimum
- Tenant admin / HR attendance monitor:
  - daftar attendance harian
  - filter berdasarkan tanggal, department, dan status
  - detail record attendance
- Manager visibility minimum:
  - manager bisa melihat attendance direct report
- Audit log untuk check-in manual, check-out manual, dan adjustment sensitif.
- Scheduler/queue lanjutan untuk auto-marking baseline dan notifikasi internal sederhana bila dibutuhkan.

## Out of Scope
- Biometric integration
- Geofencing
- Face recognition
- Fingerprint device connector
- Offline sync
- Native mobile app
- Rotating roster kompleks
- Split shift kompleks
- Overtime calculation final
- Attendance correction approval workflow penuh
- Travel attendance
- Field force live tracking

## Deliverables
### 1. Work Schedule Foundation
- Tenant admin dapat mengatur workday default, jam kerja, dan toleransi keterlambatan tenant.
- Tenant admin dapat membuat shift master sederhana.

### 2. Shift Assignment
- Employee dapat memiliki shift default aktif.
- Assignment shift mendukung effective date minimum agar perubahan tidak merusak histori.

### 3. Attendance Capture
- Employee dapat check-in dan check-out dari area self-service.
- Attendance record harian tersimpan konsisten dalam tenant boundary.
- Status dasar attendance dihitung dari jam check-in terhadap shift aktif.

### 4. Attendance Monitor
- HR admin dapat melihat daftar attendance harian tenant.
- Manager dapat melihat direct report attendance minimum.
- HR admin dapat melakukan manual adjustment terbatas dengan audit log.

### 5. Self-Service Attendance
- Employee dapat melihat status hari ini dan riwayat attendance singkat.
- PWA shortcut attendance tidak lagi placeholder dan mengarah ke flow check-in/check-out nyata.

### 6. Data Contracts
- `WorkSchedule`: `tenant_id`, `name`, `timezone`, `workdays`, `default_start_time`, `default_end_time`, `late_tolerance_minutes`
- `Shift`: `tenant_id`, `name`, `code optional`, `start_time`, `end_time`, `check_in_start_time optional`, `check_in_end_time optional`, `break_minutes optional`, `is_active`
- `ShiftAssignment`: `tenant_id`, `employee_id`, `shift_id`, `effective_start_date`, `effective_end_date optional`, `is_primary`
- `AttendanceRecord`: `tenant_id`, `employee_id`, `shift_id optional`, `attendance_date`, `clock_in_at optional`, `clock_out_at optional`, `status`, `source`, `late_minutes default 0`, `notes optional`, `adjusted_by optional`

## Implementation Notes
- Tetap gunakan `shared tables + tenant_id`.
- Attendance record harus immutable seperlunya; perubahan sensitif sebaiknya dicatat sebagai adjustment, bukan overwrite buta tanpa jejak.
- Gunakan bounded context ringan tambahan:
  - `Attendance`
  - `Scheduling`
- PWA tetap baseline; fokus ke flow web installable, bukan offline-first sync engine.
- Jika shift assignment belum ada untuk employee, fallback boleh memakai work schedule default tenant selama aturan ini konsisten.

## Acceptance Criteria
- Tenant admin dapat membuat shift aktif.
- Tenant admin atau HR admin dapat menetapkan shift default ke employee.
- Employee dapat check-in sekali untuk hari kerja aktif dan tidak bisa check-in berulang tanpa aturan yang valid.
- Employee dapat check-out untuk attendance record yang sedang aktif.
- Attendance harian dapat difilter minimal berdasarkan tanggal, status, dan department.
- Manager hanya bisa melihat attendance employee yang berada di bawah scope reporting line miliknya.
- Manual adjustment attendance tercatat di audit log.

## Test Plan
- Feature test CRUD shift.
- Feature test shift assignment ke employee.
- Feature test check-in employee.
- Feature test check-out employee.
- Feature test penentuan status `present` vs `late`.
- Feature test tenant isolation untuk attendance dan shift tables.
- Feature test RBAC attendance:
  - `hr_admin` bisa monitor dan adjust
  - `manager` hanya bisa melihat direct report
  - `employee` hanya bisa check-in/out dan melihat riwayat sendiri
- Smoke test employee self-service attendance page.
- Smoke test tenant admin attendance monitor.

## Risks / Notes
- Attendance terlihat sederhana, tetapi definisi satu hari kerja, fallback schedule, dan perubahan shift bisa mudah menimbulkan edge case jika tidak dikunci sejak awal.
- Jangan membangun rules engine kompleks untuk attendance pada phase ini; fokus ke alur kerja harian yang stabil dulu.
- Data attendance akan dipakai phase 5, jadi struktur histori harus dijaga rapi sejak sekarang.

## Phase 3 Definition of Done
- Work schedule dan shift master tersedia.
- Shift assignment employee tersedia.
- Employee check-in/check-out berjalan.
- Attendance monitor tenant berjalan.
- Manual adjustment dasar tersedia dengan audit log.
- PWA shortcut attendance mengarah ke flow nyata.
- Test baseline Phase 3 lulus.
