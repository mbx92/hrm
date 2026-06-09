# Phase 7 Task List

## Epic 1: Job Opening Foundation
- [ ] Buat model dan migration untuk `job_openings`.
- [ ] Buat halaman list lowongan tenant.
- [ ] Buat form create/edit lowongan.
- [ ] Tambahkan status `draft`, `open`, dan `closed`.
- [ ] Tambahkan relasi lowongan ke department dan branch bila tersedia.

## Epic 2: Candidate Data Model
- [ ] Buat model dan migration untuk `candidates`.
- [ ] Tambahkan upload resume minimum.
- [ ] Tambahkan field source, kontak, dan stage kandidat.
- [ ] Buat halaman detail kandidat.
- [ ] Pastikan file resume tersimpan di storage privat.

## Epic 3: Candidate Pipeline
- [ ] Buat model dan migration untuk `candidate_stage_histories`.
- [ ] Buat halaman kandidat per lowongan.
- [ ] Tambahkan aksi move stage kandidat.
- [ ] Tampilkan histori perpindahan stage.
- [ ] Tambahkan filter kandidat berdasarkan stage.

## Epic 4: Interview Scheduling
- [ ] Buat model dan migration untuk `interview_schedules`.
- [ ] Buat form schedule interview minimum.
- [ ] Tambahkan field interviewer optional, waktu, dan notes.
- [ ] Tampilkan list jadwal interview pada detail kandidat.
- [ ] Tambahkan status minimum untuk jadwal interview.

## Epic 5: Hiring Handoff
- [ ] Tambahkan aksi mark candidate as hired.
- [ ] Buat flow handoff kandidat hired menjadi employee draft.
- [ ] Prefill data kandidat ke form employee.
- [ ] Cegah handoff ganda untuk kandidat yang sama tanpa flow jelas.

## Epic 6: RBAC and Audit
- [ ] Tambahkan policy/gate untuk recruitment management.
- [ ] Tambahkan policy/gate untuk candidate stage changes.
- [ ] Pastikan manager hanya melihat kandidat yang relevan minimum.
- [ ] Tambahkan audit log perubahan stage kandidat.
- [ ] Tambahkan audit log hiring handoff.

## Epic 7: Seeders and Sample Data
- [ ] Tambahkan sample job openings tenant.
- [ ] Tambahkan sample candidates.
- [ ] Tambahkan sample stage histories.
- [ ] Tambahkan sample interview schedules.

## Epic 8: Test Baseline
- [ ] Tambahkan feature test CRUD job opening.
- [ ] Tambahkan feature test create candidate.
- [ ] Tambahkan feature test move candidate stage.
- [ ] Tambahkan feature test create interview schedule.
- [ ] Tambahkan feature test hiring handoff ke employee draft.
- [ ] Tambahkan feature test tenant isolation recruitment domain.
- [ ] Tambahkan feature test RBAC recruitment area.
- [ ] Tambahkan smoke test job opening list.
- [ ] Tambahkan smoke test candidate pipeline page.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1` dan `Epic 2` lebih dulu agar lowongan dan kandidat punya fondasi data.
- [ ] Lanjutkan ke `Epic 3` dan `Epic 4` untuk pipeline dan interview flow.
- [ ] Tambahkan `Epic 5` dan `Epic 6` setelah recruitment inti stabil.
- [ ] Tutup Phase 7 dengan `Epic 7` dan `Epic 8`.
