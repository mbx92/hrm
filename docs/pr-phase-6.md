# PR Phase 6: Approval Extensions, Attendance Correction, and Overtime Baseline

## Summary
Phase 6 fokus pada workflow operasional lanjutan yang muncul setelah attendance, leave, dan payroll baseline tersedia. PR ini mencakup approval workflow terbatas untuk attendance correction dan overtime request, inbox approval terpadu untuk manager dan HR, notification center minimum, serta auditability yang lebih kuat untuk perubahan operasional sensitif.

## Goals
- Menyediakan approval flow nyata untuk kasus operasional yang paling sering terjadi setelah attendance berjalan.
- Menyatukan request dan approval minimum dalam satu pengalaman kerja yang rapi untuk employee, manager, dan HR.
- Menyediakan dasar notification center agar user tidak hanya bergantung pada email.
- Menjaga histori perubahan attendance dan overtime tetap dapat diaudit.

## In Scope
- Approval inbox terpadu:
  - request pending milik approver
  - request submitted milik requester
  - filter berdasarkan tipe request dan status
- Attendance correction request:
  - correction clock-in
  - correction clock-out
  - correction notes
  - approval manager atau HR sesuai aturan minimum
- Overtime request baseline:
  - request tanggal
  - durasi
  - alasan
  - approve/reject
- Notification center minimum:
  - in-app notification list
  - unread/read state
  - notification untuk submit, approve, reject, dan reminder minimum
- Request audit trail:
  - siapa submit
  - siapa review
  - kapan berubah status
  - catatan reviewer
- Integration minimum:
  - approved attendance correction memperbarui record attendance target
  - approved overtime request tersedia sebagai input payroll baseline fase berikutnya bila dibutuhkan

## Out of Scope
- Workflow builder generik
- Approval matrix bebas tanpa batas
- SLA monitoring kompleks
- Push notification mobile native
- Real-time websocket center kompleks
- Project-based timesheet penuh
- Overtime formula payroll final
- Escalation engine kompleks

## Deliverables
### 1. Approval Inbox
- Manager dan HR memiliki inbox approval minimum.
- Employee dapat melihat histori request dan status review.

### 2. Attendance Correction Workflow
- Employee dapat mengirim correction request untuk attendance record tertentu.
- Manager atau HR dapat approve/reject correction request.
- Attendance record berubah hanya melalui flow yang dapat diaudit.

### 3. Overtime Request Baseline
- Employee dapat submit overtime request.
- Manager dapat approve atau reject overtime request direct report.
- HR dapat memonitor overtime tenant.

### 4. Notification Center
- User dapat melihat notifikasi penting di dalam aplikasi.
- Notifikasi minimum tersedia untuk request submitted, approved, rejected, dan reminder pending.

### 5. Data Contracts
- `ApprovalRequest`: `tenant_id`, `request_type`, `requester_employee_id`, `approver_employee_id optional`, `target_type optional`, `target_id optional`, `status`, `submitted_at`, `reviewed_at optional`, `review_note optional`, `payload`
- `AttendanceCorrectionRequest`: `tenant_id`, `employee_id`, `attendance_record_id`, `requested_clock_in_at optional`, `requested_clock_out_at optional`, `reason`, `status`, `approval_request_id`
- `OvertimeRequest`: `tenant_id`, `employee_id`, `attendance_record_id optional`, `request_date`, `requested_minutes`, `reason`, `status`, `approval_request_id`
- `Notification`: `tenant_id optional`, `user_id`, `type`, `title`, `body`, `action_url optional`, `read_at optional`, `metadata optional`

## Implementation Notes
- Tetap gunakan approval chain minimum berbasis manager langsung, dengan fallback HR bila diperlukan.
- Jangan membuat engine approval universal; cukup request type yang benar-benar dipakai phase ini.
- Attendance correction sebaiknya menyimpan snapshot nilai lama dan nilai usulan agar histori perubahan jelas.
- Notification center cukup berbasis database + UI list; tidak perlu real-time kompleks pada fase ini.

## Acceptance Criteria
- Employee dapat submit attendance correction request.
- Manager direct report dapat approve atau reject correction request tersebut.
- Employee dapat submit overtime request.
- Manager direct report dapat approve atau reject overtime request tersebut.
- Approved attendance correction mengubah attendance record target dengan jejak audit yang jelas.
- User dapat melihat notifikasi in-app minimum untuk request dan approval penting.

## Test Plan
- Feature test submit attendance correction request.
- Feature test approve attendance correction request.
- Feature test reject attendance correction request.
- Feature test submit overtime request.
- Feature test approve overtime request.
- Feature test reject overtime request.
- Feature test tenant isolation approval domain.
- Feature test RBAC approval inbox.
- Feature test notification read/unread flow.
- Smoke test approval inbox manager.
- Smoke test request history employee.

## Risks / Notes
- Approval domain mudah melebar. Phase ini sengaja dibatasi ke correction dan overtime agar flow tetap terkendali.
- Attendance correction memengaruhi histori operasional dan payroll; audit trail harus diperlakukan sebagai kebutuhan utama.
- Notification center tidak boleh menjadi sistem kedua yang saling bertentangan dengan email; gunakan sebagai pelengkap, bukan pengganti total.

## Phase 6 Definition of Done
- Approval inbox minimum tersedia.
- Attendance correction request berjalan.
- Overtime request baseline berjalan.
- Notification center minimum tersedia.
- Audit trail request dan review tersedia.
- Test baseline Phase 6 lulus.
