# PR Phase 8: Performance Review, Goals, and Manager Feedback

## Summary
Phase 8 fokus pada performance management baseline untuk membantu tenant menjalankan review period sederhana. PR ini mencakup goal setting minimum, review cycle, self review, manager review, calibration note ringan, dan histori performance yang dapat diakses sesuai role agar appraisal mulai menjadi bagian operasional HR.

## Goals
- Menyediakan modul appraisal baseline yang cukup ringan untuk tenant.
- Menjadikan manager dapat memberi feedback terstruktur ke direct report.
- Menyediakan histori performance minimum untuk employee dan HR.
- Menghindari scope performance system yang terlalu kompleks di fase awal.

## In Scope
- Goal baseline:
  - title
  - description optional
  - target date optional
  - status draft/active/completed
- Review cycle baseline:
  - nama cycle
  - periode
  - status draft/open/closed
- Review form minimum:
  - self review summary
  - manager review summary
  - strengths
  - improvement areas
  - overall rating sederhana
- Review participants:
  - employee
  - direct manager
  - HR visibility
- Calibration notes ringan:
  - internal note oleh HR atau manager
- Performance history:
  - employee dapat melihat review final miliknya
  - manager dapat melihat histori direct report minimum
- Audit log untuk finalisasi review penting.

## Out of Scope
- 360 review kompleks
- KPI engine dinamis
- Competency library enterprise
- Forced ranking
- Compensation planning integration penuh
- Succession planning
- Real-time pulse survey
- AI-generated performance recommendation

## Deliverables
### 1. Goal Setting
- Manager atau employee dapat membuat goal minimum sesuai aturan tenant.
- Goal dapat ditandai aktif atau selesai.

### 2. Review Cycle
- HR dapat membuka review cycle baru.
- Employee dan manager dapat mengisi review dalam cycle aktif.

### 3. Review Completion
- Self review dan manager review tersedia.
- Review dapat difinalisasi dan dibekukan dari edit biasa.

### 4. Performance History
- Employee dapat melihat review final miliknya.
- Manager dapat melihat histori review direct report minimum.

### 5. Data Contracts
- `PerformanceCycle`: `tenant_id`, `name`, `period_start`, `period_end`, `status`, `opened_at optional`, `closed_at optional`
- `Goal`: `tenant_id`, `employee_id`, `title`, `description optional`, `target_date optional`, `status`, `created_by`
- `PerformanceReview`: `tenant_id`, `performance_cycle_id`, `employee_id`, `manager_employee_id optional`, `self_summary optional`, `manager_summary optional`, `strengths optional`, `improvement_areas optional`, `overall_rating optional`, `status`, `submitted_at optional`, `finalized_at optional`
- `PerformanceCalibrationNote`: `tenant_id`, `performance_review_id`, `author_employee_id optional`, `note`, `visibility`

## Implementation Notes
- Review flow phase ini cukup satu manager langsung; jangan membangun multi-reviewer matrix kompleks.
- Rating sebaiknya sederhana dan eksplisit agar tenant mudah memakainya sejak awal.
- Goal dan review perlu punya histori final yang stabil; finalisasi review harus mengunci snapshot.
- Calibration note cukup internal dan terbatas pada HR atau manager sesuai role.

## Acceptance Criteria
- HR dapat membuat performance cycle.
- Employee atau manager dapat membuat goal minimum.
- Employee dapat mengisi self review pada cycle aktif.
- Manager dapat mengisi manager review direct report.
- Review final dapat dilihat employee setelah difinalisasi.
- Audit log tercatat untuk finalisasi review.

## Test Plan
- Feature test CRUD performance cycle.
- Feature test create goal.
- Feature test submit self review.
- Feature test submit manager review.
- Feature test finalize review.
- Feature test tenant isolation performance domain.
- Feature test RBAC performance area.
- Smoke test review cycle page.
- Smoke test employee performance history page.

## Risks / Notes
- Performance review sering dipenuhi kebutuhan kustom. Phase ini sengaja membatasi bentuk review agar tenant bisa mulai tanpa konfigurasi berat.
- Review final menyangkut data sensitif; akses dan perubahan setelah finalisasi harus sangat jelas.
- Jika rating dipakai untuk keputusan kompensasi nantinya, snapshot review harus dijaga akurat.

## Phase 8 Definition of Done
- Goal setting minimum tersedia.
- Performance cycle baseline tersedia.
- Self review dan manager review berjalan.
- Review final dan histori performance tersedia.
- Audit log finalisasi review tersedia.
- Test baseline Phase 8 lulus.
