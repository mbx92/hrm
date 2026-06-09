# Phase 9 Task List

## Epic 1: Asset Registry Foundation
- [ ] Buat model dan migration untuk `assets`.
- [ ] Buat halaman list asset registry.
- [ ] Buat form create/edit asset.
- [ ] Tambahkan field kode, kategori, status, dan kondisi minimum.
- [ ] Tambahkan pencarian asset minimum.

## Epic 2: Asset Assignment History
- [ ] Buat model dan migration untuk `asset_assignments`.
- [ ] Buat form assign asset ke employee.
- [ ] Buat aksi return asset dari employee.
- [ ] Simpan assignment note dan return note minimum.
- [ ] Tampilkan histori assignment asset pada detail asset atau employee.

## Epic 3: Employee Document Vault
- [ ] Buat model dan migration untuk `employee_documents`.
- [ ] Buat upload dokumen employee minimum.
- [ ] Tambahkan document type dan expiry date optional.
- [ ] Pastikan file dokumen tersimpan di storage privat.
- [ ] Buat halaman list dokumen per employee.

## Epic 4: Offboarding Workflow
- [ ] Buat model dan migration untuk `offboarding_cases`.
- [ ] Buat model dan migration untuk `offboarding_checklist_items`.
- [ ] Buat form create offboarding case.
- [ ] Tambahkan checklist minimum untuk handover dan asset return.
- [ ] Tambahkan aksi close offboarding case setelah syarat minimum selesai.

## Epic 5: Lifecycle Integration
- [ ] Sinkronkan offboarding case dengan status employee minimum.
- [ ] Tampilkan daftar asset aktif milik employee pada offboarding case.
- [ ] Tambahkan warning jika asset belum kembali saat offboarding ditutup.
- [ ] Tambahkan reminder minimum untuk dokumen expiring bila dibutuhkan.

## Epic 6: RBAC and Audit
- [ ] Tambahkan policy/gate untuk asset management.
- [ ] Tambahkan policy/gate untuk employee document access.
- [ ] Tambahkan policy/gate untuk offboarding management.
- [ ] Tambahkan audit log assign asset.
- [ ] Tambahkan audit log return asset.
- [ ] Tambahkan audit log create dan close offboarding case.

## Epic 7: Seeders and Sample Data
- [ ] Tambahkan sample assets tenant.
- [ ] Tambahkan sample asset assignments.
- [ ] Tambahkan sample employee documents.
- [ ] Tambahkan sample offboarding case dan checklist.

## Epic 8: Test Baseline
- [ ] Tambahkan feature test CRUD asset.
- [ ] Tambahkan feature test assign asset ke employee.
- [ ] Tambahkan feature test return asset dari employee.
- [ ] Tambahkan feature test upload employee document.
- [ ] Tambahkan feature test create offboarding case.
- [ ] Tambahkan feature test update offboarding checklist.
- [ ] Tambahkan feature test tenant isolation asset/document domain.
- [ ] Tambahkan feature test RBAC asset/document/offboarding area.
- [ ] Tambahkan smoke test asset registry page.
- [ ] Tambahkan smoke test offboarding case page.

## Suggested Delivery Order
- [ ] Selesaikan `Epic 1`, `Epic 2`, dan `Epic 3` lebih dulu agar asset dan dokumen punya fondasi data.
- [ ] Lanjutkan ke `Epic 4` dan `Epic 5` untuk offboarding flow.
- [ ] Tambahkan `Epic 6` setelah operasi inti stabil.
- [ ] Tutup Phase 9 dengan `Epic 7` dan `Epic 8`.
