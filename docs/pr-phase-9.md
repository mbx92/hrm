# PR Phase 9: Asset Management, Employee Documents, and Offboarding Workflow

## Summary
Phase 9 fokus pada operasional employee lifecycle yang lebih lengkap setelah hire aktif. PR ini mencakup asset assignment sederhana, document vault minimum, offboarding checklist baseline, return asset tracking, dan status handover agar tenant bisa mengelola aset dan dokumen penting dengan lebih tertib.

## Goals
- Menyediakan fondasi asset management yang cukup untuk operasi HR sehari-hari.
- Menyediakan tempat penyimpanan dokumen employee yang aman dan terstruktur.
- Menjadikan offboarding tidak hanya perubahan status employee, tetapi flow kerja yang bisa dipantau.
- Menjaga scope tetap ringan dan tidak berubah menjadi ITAM atau DMS enterprise penuh.

## In Scope
- Asset baseline:
  - asset code
  - asset name
  - category optional
  - assigned employee optional
  - assigned date
  - condition status
  - return status
- Asset assignment:
  - assign ke employee
  - return dari employee
  - catatan kondisi minimum
- Employee document vault minimum:
  - document type
  - file upload
  - expiry date optional
  - visibility minimum
- Offboarding workflow baseline:
  - request offboarding
  - effective date
  - checklist minimum
  - asset return tracking
  - document/status handover note
- HR visibility:
  - daftar asset
  - daftar document employee
  - daftar offboarding case
- Audit log untuk assignment asset, return asset, dan perubahan status offboarding sensitif.

## Out of Scope
- IT asset lifecycle kompleks
- Procurement workflow
- Maintenance schedule kompleks
- E-signature document workflow
- OCR dokumen
- Legal retention engine
- Visitor or facility management
- Cross-tenant asset sharing

## Deliverables
### 1. Asset Registry
- Tenant dapat membuat dan melihat asset registry dasar.
- Asset dapat di-assign dan di-return dari employee.

### 2. Employee Document Vault
- HR dapat menyimpan dokumen employee minimum secara privat.
- Dokumen dapat dikelompokkan dengan type dan expiry date optional.

### 3. Offboarding Workflow
- HR dapat membuat offboarding case.
- Checklist minimum dan return asset status dapat dipantau.
- Employee status offboarding dapat ditutup setelah syarat minimum selesai.

### 4. Data Contracts
- `Asset`: `tenant_id`, `asset_code`, `name`, `category optional`, `serial_number optional`, `status`, `condition_status optional`, `notes optional`
- `AssetAssignment`: `tenant_id`, `asset_id`, `employee_id`, `assigned_at`, `returned_at optional`, `assignment_note optional`, `return_note optional`, `status`
- `EmployeeDocument`: `tenant_id`, `employee_id`, `document_type`, `file_path`, `file_name`, `expires_at optional`, `visibility`, `uploaded_by`
- `OffboardingCase`: `tenant_id`, `employee_id`, `effective_date`, `reason optional`, `status`, `initiated_by`, `closed_at optional`, `handover_note optional`
- `OffboardingChecklistItem`: `tenant_id`, `offboarding_case_id`, `label`, `status`, `completed_at optional`, `completed_by optional`

## Implementation Notes
- Asset assignment perlu menyimpan histori, bukan hanya pointer asset ke employee saat ini.
- Employee documents harus berada di storage privat dengan akses role yang ketat.
- Offboarding checklist sebaiknya sederhana dan bisa diperluas nanti, bukan workflow engine kompleks.
- Hubungkan offboarding dengan status employee dan asset return secara minimum, tanpa memaksa seluruh integrasi kompleks sejak awal.

## Acceptance Criteria
- HR dapat membuat asset baru.
- HR dapat assign asset ke employee.
- HR dapat return asset dari employee dengan catatan minimum.
- HR dapat upload dokumen employee secara privat.
- HR dapat membuat offboarding case.
- Offboarding case dapat melacak checklist dan asset return minimum.
- Audit log tercatat untuk assignment dan return asset serta perubahan offboarding penting.

## Test Plan
- Feature test CRUD asset.
- Feature test assign asset ke employee.
- Feature test return asset dari employee.
- Feature test upload employee document.
- Feature test create offboarding case.
- Feature test update offboarding checklist.
- Feature test tenant isolation asset dan document domain.
- Feature test RBAC asset/document/offboarding area.
- Smoke test asset registry page.
- Smoke test offboarding case page.

## Risks / Notes
- Asset dan document management sama-sama menyimpan data sensitif; boundary akses harus sangat jelas.
- Offboarding mudah tersisa sebagai status saja. Phase ini sengaja menambahkan checklist agar flow punya bentuk operasional nyata.
- Return asset yang tidak sinkron dengan employee status bisa membingungkan; perlu aturan finalisasi minimum yang jelas.

## Phase 9 Definition of Done
- Asset registry baseline tersedia.
- Asset assignment dan return berjalan.
- Employee document vault minimum tersedia.
- Offboarding workflow baseline tersedia.
- Audit log asset dan offboarding sensitif tersedia.
- Test baseline Phase 9 lulus.
