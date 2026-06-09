# PR Phase 4: Leave Management and Manager-Chain Approval

## Summary
Phase 4 fokus pada leave management operasional dan approval chain minimum. PR ini mencakup leave type dan policy dasar, holiday calendar tenant, leave balance, leave request oleh employee, approval manager berjenjang sederhana, serta visibilitas HR untuk memastikan leave mulai menjadi workflow operasional yang benar-benar dipakai tenant.

## Goals
- Menjadikan employee dapat mengajukan cuti/izin dari aplikasi.
- Menyediakan manager-chain approval minimum yang sesuai struktur organisasi tenant.
- Menyediakan leave balance yang dapat diaudit dan dipahami HR.
- Menyiapkan dampak data leave untuk attendance dan payroll phase berikutnya.

## In Scope
- Leave master data:
  - leave type
  - paid vs unpaid
  - annual quota default
  - carry forward simple flag
  - attachment requirement flag optional
- Holiday calendar tenant:
  - public holiday manual
  - company holiday manual
- Leave balance baseline:
  - opening balance
  - accrual hasil scheduler
  - manual adjustment
  - used balance
- Leave request flow:
  - draft optional
  - submit
  - cancel sebelum diproses
  - approve
  - reject
- Manager-chain approval baseline:
  - direct manager sebagai approver pertama
  - HR admin memiliki visibility dan override terbatas bila dibutuhkan
- Employee self-service leave:
  - create request
  - lihat balance
  - lihat riwayat request
- Manager/HR inbox:
  - daftar request pending
  - detail request
  - aksi approve/reject
- Dampak minimum ke attendance:
  - hari approved leave dapat ditandai sebagai non-absent pada monitor attendance bila integrasi minimum dibutuhkan
- Audit log dan notifikasi email/job minimum untuk request dan approval penting.

## Out of Scope
- Workflow builder generik
- Multi-step approval yang dapat dikustomisasi bebas
- Reimbursement
- Dinas/travel request
- Sick note verification otomatis
- Public holiday API sync
- Leave encashment
- Compensatory leave yang kompleks
- Overtime approval
- SLA analytics approval kompleks

## Deliverables
### 1. Leave Policy and Holiday Setup
- Tenant admin dapat membuat leave type dan quota dasar.
- Tenant admin dapat mengelola holiday calendar tenant.

### 2. Leave Balance Baseline
- Employee memiliki saldo leave yang dapat dibaca sistem.
- HR admin dapat melakukan adjustment saldo dengan audit log.
- Scheduler accrual tidak lagi sekadar stub dan mulai mengubah balance sesuai aturan minimum.

### 3. Employee Leave Request
- Employee dapat mengajukan leave request dengan tanggal, alasan, dan leave type.
- Employee dapat melihat saldo sebelum submit.
- Employee dapat melihat histori request miliknya.

### 4. Manager Approval Flow
- Manager dapat melihat request dari direct report.
- Manager dapat approve atau reject request.
- HR admin dapat memonitor seluruh request tenant dan melakukan override bila policy membolehkan.

### 5. Data Contracts
- `LeaveType`: `tenant_id`, `name`, `code optional`, `is_paid`, `annual_quota`, `carry_forward_enabled`, `requires_attachment`, `is_active`
- `Holiday`: `tenant_id`, `name`, `holiday_date`, `type`, `is_recurring`
- `LeaveBalance`: `tenant_id`, `employee_id`, `leave_type_id`, `year`, `opening_balance`, `accrued_balance`, `used_balance`, `adjusted_balance`
- `LeaveRequest`: `tenant_id`, `employee_id`, `leave_type_id`, `approver_employee_id optional`, `start_date`, `end_date`, `total_days`, `reason optional`, `status`, `submitted_at optional`, `reviewed_at optional`, `review_note optional`
- `LeaveBalanceLedger`: `tenant_id`, `employee_id`, `leave_type_id`, `leave_request_id optional`, `entry_type`, `amount`, `effective_date`, `notes optional`, `actor_id optional`

## Implementation Notes
- Gunakan `manager_id` pada employee sebagai approval chain default phase ini.
- Jangan membangun approval graph generik; satu chain sederhana lebih aman untuk MVP.
- Leave balance sebaiknya berbasis ledger atau pendekatan yang menjaga histori perubahan, bukan sekadar overwrite angka akhir.
- Integrasi attendance cukup minimum dan fokus pada konsistensi status, bukan sinkronisasi real-time yang rumit.
- Fitur leave perlu tetap aman untuk employee tanpa manager; fallback approver harus jelas, misalnya HR admin atau tenant owner sesuai aturan yang dipilih.

## Acceptance Criteria
- Tenant admin dapat membuat leave type aktif.
- Tenant admin dapat membuat holiday calendar tenant.
- Employee dapat melihat saldo leave dasar miliknya.
- Employee dapat submit leave request.
- Manager direct report dapat approve atau reject request tersebut.
- Leave balance berkurang saat request approved sesuai aturan minimum.
- HR admin dapat melihat seluruh request tenant.
- Audit log tercatat untuk adjustment saldo dan keputusan approval.

## Test Plan
- Feature test CRUD leave type.
- Feature test CRUD holiday calendar.
- Feature test generate atau update leave balance baseline.
- Feature test submit leave request employee.
- Feature test cancel leave request yang belum diproses.
- Feature test approve leave request oleh manager.
- Feature test reject leave request oleh manager.
- Feature test tenant isolation untuk leave tables.
- Feature test RBAC leave area:
  - `employee` submit dan lihat miliknya sendiri
  - `manager` approve direct report saja
  - `hr_admin` monitor seluruh tenant
- Smoke test employee self-service leave page.
- Smoke test manager approval inbox.

## Risks / Notes
- Leave balance adalah area sensitif; tanpa histori yang rapi, dispute akan sulit dilacak.
- Approval chain bisa cepat menjadi kompleks. Phase ini sengaja membatasi ke direct manager + override HR agar implementasi tetap terkendali.
- Integrasi attendance dan leave harus dijaga supaya hari cuti approved tidak diperlakukan sebagai absence biasa.

## Phase 4 Definition of Done
- Leave type dan holiday calendar tersedia.
- Leave balance baseline berjalan.
- Employee leave request berjalan.
- Manager-chain approval minimum berjalan.
- HR monitoring dan audit log tersedia.
- Scheduler accrual leave benar-benar mengubah balance minimum.
- Test baseline Phase 4 lulus.
