# PR Phase 7: Recruitment, Candidate Pipeline, and Hiring Handoff

## Summary
Phase 7 fokus pada recruitment baseline untuk tenant yang ingin mengelola lowongan dan kandidat sebelum kandidat menjadi employee. PR ini mencakup job opening dasar, candidate pipeline sederhana, interview scheduling minimum, hiring decision, dan handoff data kandidat terpilih menjadi employee draft agar proses rekrutmen terhubung ke HR core.

## Goals
- Menyediakan modul recruitment baseline yang benar-benar bisa dipakai tenant untuk lowongan sederhana.
- Menyatukan alur kandidat dari apply sampai hiring decision dalam satu sistem.
- Menyiapkan handoff yang rapi dari candidate ke employee draft.
- Menjaga scope recruitment tetap ringan dan tidak berubah menjadi ATS kompleks.

## In Scope
- Job opening baseline:
  - title
  - department optional
  - branch optional
  - employment type
  - status draft/open/closed
  - vacancy count optional
- Candidate baseline:
  - full name
  - email
  - phone optional
  - source
  - applied position
  - resume file optional
- Candidate pipeline sederhana:
  - applied
  - screening
  - interview
  - offered
  - hired
  - rejected
- Interview scheduling minimum:
  - tanggal dan waktu
  - interviewer optional
  - notes
- Hiring handoff:
  - candidate hired dapat dibuat menjadi employee draft
  - data dasar kandidat dibawa ke form employee
- Recruitment visibility:
  - HR admin dan tenant owner dapat kelola lowongan dan kandidat
  - manager dapat melihat kandidat untuk requisition yang relevan minimum
- Audit log untuk perubahan stage kandidat sensitif.

## Out of Scope
- Career site publik penuh
- Email campaign massal kandidat
- Talent pool kompleks
- Offer letter generation otomatis
- Background check integration
- Job board integration
- Advanced interview scorecard
- Referral program kompleks
- Multi-company recruiting hub

## Deliverables
### 1. Job Opening Management
- Tenant dapat membuat dan mengelola lowongan dasar.
- Lowongan dapat dibuka dan ditutup sesuai kebutuhan tenant.

### 2. Candidate Pipeline
- Tenant dapat menambahkan kandidat ke lowongan.
- Kandidat dapat dipindahkan antar stage pipeline sederhana.
- Tenant dapat melihat daftar kandidat per lowongan.

### 3. Interview Scheduling
- Tenant dapat mencatat jadwal interview minimum.
- Catatan interview dasar tersedia pada kandidat.

### 4. Hiring Handoff
- Kandidat dengan status `hired` dapat diubah menjadi employee draft.
- Handoff meminimalkan input ulang data kandidat.

### 5. Data Contracts
- `JobOpening`: `tenant_id`, `title`, `code optional`, `department_id optional`, `branch_id optional`, `employment_type`, `vacancy_count optional`, `status`, `opened_at optional`, `closed_at optional`, `description optional`
- `Candidate`: `tenant_id`, `job_opening_id`, `full_name`, `email`, `phone optional`, `source optional`, `resume_path optional`, `current_stage`, `applied_at`, `notes optional`
- `CandidateStageHistory`: `tenant_id`, `candidate_id`, `from_stage optional`, `to_stage`, `changed_by`, `changed_at`, `notes optional`
- `InterviewSchedule`: `tenant_id`, `candidate_id`, `scheduled_at`, `interviewer_employee_id optional`, `location optional`, `notes optional`, `status`

## Implementation Notes
- Recruitment phase ini harus tetap ringan; fokus pada pipeline dan handoff, bukan ATS enterprise penuh.
- Candidate resume upload cukup minimum dan tersimpan aman di storage privat.
- Handoff ke employee sebaiknya menghasilkan draft, bukan otomatis employee aktif penuh tanpa review HR.
- Jika manager visibility dibutuhkan, kaitkan ke lowongan yang sesuai department atau requisition sederhana.

## Acceptance Criteria
- HR admin dapat membuat lowongan baru.
- HR admin dapat menambahkan kandidat ke lowongan.
- Kandidat dapat dipindah antar stage pipeline minimum.
- Tenant dapat mencatat interview schedule minimum.
- Kandidat dengan status `hired` dapat dibuat menjadi employee draft.
- Audit log tercatat untuk perpindahan stage kandidat penting.

## Test Plan
- Feature test CRUD job opening.
- Feature test create candidate.
- Feature test move candidate stage.
- Feature test create interview schedule.
- Feature test hiring handoff candidate ke employee draft.
- Feature test tenant isolation recruitment domain.
- Feature test RBAC recruitment area.
- Smoke test job opening list.
- Smoke test candidate pipeline page.

## Risks / Notes
- Recruitment mudah melebar menjadi ATS penuh. Phase ini sengaja fokus ke kebutuhan tenant yang paling dekat dengan employee onboarding.
- Handoff ke employee draft harus menghindari duplikasi data yang membingungkan HR.
- Resume dan data kandidat termasuk data sensitif; akses harus dijaga ketat.

## Phase 7 Definition of Done
- Job opening baseline tersedia.
- Candidate pipeline sederhana berjalan.
- Interview scheduling minimum tersedia.
- Hiring handoff ke employee draft tersedia.
- Audit log perubahan stage kandidat tersedia.
- Test baseline Phase 7 lulus.
