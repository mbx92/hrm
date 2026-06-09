<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\Branch;
use App\Models\CompanyProfile;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Plan;
use App\Models\Position;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedPlans();
        $this->seedPlatformAdmin();
        $this->seedDemoTenant();
    }

    private function seedPlans(): void
    {
        $plans = [
            [
                'code' => 'basic',
                'name' => 'Basic',
                'description' => 'Untuk UMKM yang baru memulai.',
                'monthly_price' => 199000,
                'employee_limit' => 25,
                'feature_flags' => ['attendance', 'leave'],
            ],
            [
                'code' => 'pro',
                'name' => 'Pro',
                'description' => 'Untuk tim yang butuh workflow lebih rapi.',
                'monthly_price' => 499000,
                'employee_limit' => 100,
                'feature_flags' => ['attendance', 'leave', 'billing'],
            ],
            [
                'code' => 'enterprise',
                'name' => 'Enterprise',
                'description' => 'Untuk kebutuhan operasional lebih besar.',
                'monthly_price' => 1499000,
                'employee_limit' => 500,
                'feature_flags' => ['attendance', 'leave', 'billing', 'approval'],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['code' => $plan['code']], $plan);
        }
    }

    private function seedPlatformAdmin(): void
    {
        User::query()->updateOrCreate(['email' => 'admin@hr.localhost'], [
            'name' => 'Platform Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => UserRole::PlatformSuperAdmin,
            'tenant_id' => null,
        ]);
    }

    private function seedDemoTenant(): void
    {
        $tenant = Tenant::query()->updateOrCreate(['subdomain' => 'contoh'], [
            'name' => 'Contoh Karya Nusantara',
            'slug' => 'contoh-karya-nusantara-contoh',
            'status' => 'active',
            'locale' => 'id',
            'timezone' => 'Asia/Jakarta',
        ]);

        $basicPlan = Plan::query()->where('code', 'basic')->first();

        Subscription::query()->updateOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'plan_id' => $basicPlan->id,
                'status' => 'active',
                'billing_cycle' => 'monthly',
            ],
        );

        $this->seedCompanyProfile($tenant);
        $branches = $this->seedBranches($tenant);
        $departments = $this->seedDepartments($tenant);
        $positions = $this->seedPositions($tenant);
        $this->seedUsersAndEmployees($tenant, $branches, $departments, $positions);
        $this->seedAttendanceData($tenant);
        $this->seedLeaveData($tenant);
    }

    private function seedCompanyProfile(Tenant $tenant): void
    {
        CompanyProfile::query()->updateOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'address' => 'Jl. Merdeka No. 123, Jakarta Pusat 10110',
                'phone' => '+6221-5555-1234',
                'email' => 'info@contohkarya.co.id',
                'website' => 'https://contohkarya.co.id',
                'tax_id' => '01.234.567.8-901.000',
                'industry' => 'Teknologi Informasi',
                'company_size' => '11-50',
            ],
        );
    }

    private function seedBranches(Tenant $tenant): array
    {
        $branchNames = [
            ['name' => 'Kantor Pusat', 'code' => 'HO', 'address' => 'Jl. Merdeka No. 123, Jakarta Pusat'],
            ['name' => 'Cabang Surabaya', 'code' => 'SBY', 'address' => 'Jl. Pahlawan No. 45, Surabaya'],
            ['name' => 'Cabang Bandung', 'code' => 'BDG', 'address' => 'Jl. Asia Afrika No. 78, Bandung'],
        ];

        $branches = [];

        foreach ($branchNames as $data) {
            $branch = Branch::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $data['code']],
                ['name' => $data['name'], 'address' => $data['address']],
            );
            $branches[] = $branch;
        }

        return $branches;
    }

    private function seedDepartments(Tenant $tenant): array
    {
        $departmentNames = [
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Mengelola SDM, rekrutmen, dan pengembangan karyawan', 'is_active' => true],
            ['name' => 'Finance & Accounting', 'code' => 'FA', 'description' => 'Mengelola keuangan, akuntansi, dan pelaporan', 'is_active' => true],
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Pengembangan produk dan infrastruktur teknologi', 'is_active' => true],
            ['name' => 'Marketing', 'code' => 'MKT', 'description' => 'Strategi pemasaran dan komunikasi brand', 'is_active' => true],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Operasional harian dan layanan pelanggan', 'is_active' => true],
            ['name' => 'Sales', 'code' => 'SAL', 'description' => 'Penjualan dan pengembangan bisnis', 'is_active' => true],
        ];

        $departments = [];

        foreach ($departmentNames as $data) {
            $department = Department::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $data['code']],
                $data,
            );
            $departments[] = $department;
        }

        return $departments;
    }

    private function seedPositions(Tenant $tenant): array
    {
        $positionNames = [
            ['name' => 'Director', 'code' => 'DIR', 'is_active' => true],
            ['name' => 'Manager', 'code' => 'MGR', 'is_active' => true],
            ['name' => 'Supervisor', 'code' => 'SPV', 'is_active' => true],
            ['name' => 'Senior Staff', 'code' => 'SS', 'is_active' => true],
            ['name' => 'Staff', 'code' => 'STF', 'is_active' => true],
            ['name' => 'Junior Staff', 'code' => 'JS', 'is_active' => true],
            ['name' => 'Intern', 'code' => 'INT', 'is_active' => true],
        ];

        $positions = [];

        foreach ($positionNames as $data) {
            $position = Position::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $data['code']],
                $data,
            );
            $positions[] = $position;
        }

        return $positions;
    }

    private function seedUsersAndEmployees(Tenant $tenant, array $branches, array $departments, array $positions): void
    {
        $hoBranch = $branches[0];
        $sbyBranch = $branches[1];
        $bdgBranch = $branches[2];

        $hrDept = $departments[0];
        $finDept = $departments[1];
        $engDept = $departments[2];
        $mktDept = $departments[3];
        $opsDept = $departments[4];
        $salDept = $departments[5];

        $dirPos = $positions[0];
        $mgrPos = $positions[1];
        $spvPos = $positions[2];
        $ssPos = $positions[3];
        $stfPos = $positions[4];
        $jsPos = $positions[5];
        $intPos = $positions[6];

        $users = [
            // Tenant Owner (also HR Director)
            [
                'email' => 'owner@contoh.localhost',
                'name' => 'Ahmad Fauzi',
                'role' => UserRole::TenantOwner,
                'employee' => [
                    'employee_code' => 'EMP-001',
                    'full_name' => 'Ahmad Fauzi',
                    'gender' => 'male',
                    'job_title' => 'CEO & Founder',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $hrDept->id,
                    'position_id' => $dirPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2020-01-15',
                    'email' => 'ahmad@contohkarya.co.id',
                    'phone' => '0812-1111-0001',
                ],
            ],
            // HR Admin
            [
                'email' => 'hr@contoh.localhost',
                'name' => 'Siti Rahayu',
                'role' => UserRole::HrAdmin,
                'employee' => [
                    'employee_code' => 'EMP-002',
                    'full_name' => 'Siti Rahayu',
                    'gender' => 'female',
                    'job_title' => 'HR Manager',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $hrDept->id,
                    'position_id' => $mgrPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2021-03-10',
                    'email' => 'siti@contohkarya.co.id',
                    'phone' => '0812-2222-0002',
                ],
            ],
            // Manager - Engineering
            [
                'email' => 'budi@contoh.localhost',
                'name' => 'Budi Pratama',
                'role' => UserRole::Manager,
                'employee' => [
                    'employee_code' => 'EMP-003',
                    'full_name' => 'Budi Pratama',
                    'gender' => 'male',
                    'job_title' => 'Engineering Manager',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $engDept->id,
                    'position_id' => $mgrPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2021-06-01',
                    'email' => 'budi@contohkarya.co.id',
                    'phone' => '0812-3333-0003',
                ],
            ],
            // Manager - Finance
            [
                'email' => 'dewi@contoh.localhost',
                'name' => 'Dewi Anggraini',
                'role' => UserRole::Manager,
                'employee' => [
                    'employee_code' => 'EMP-004',
                    'full_name' => 'Dewi Anggraini',
                    'gender' => 'female',
                    'job_title' => 'Finance Manager',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $finDept->id,
                    'position_id' => $mgrPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2021-08-20',
                    'email' => 'dewi@contohkarya.co.id',
                    'phone' => '0812-4444-0004',
                ],
            ],
            // Regular Employee - Engineering
            [
                'email' => 'eko@contoh.localhost',
                'name' => 'Eko Susanto',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-005',
                    'full_name' => 'Eko Susanto',
                    'gender' => 'male',
                    'job_title' => 'Senior Software Engineer',
                    'branch_id' => $sbyBranch->id,
                    'department_id' => $engDept->id,
                    'position_id' => $ssPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2022-01-10',
                    'email' => 'eko@contohkarya.co.id',
                    'phone' => '0812-5555-0005',
                ],
            ],
            // Regular Employee - Marketing
            [
                'email' => 'rina@contoh.localhost',
                'name' => 'Rina Marlina',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-006',
                    'full_name' => 'Rina Marlina',
                    'gender' => 'female',
                    'job_title' => 'Marketing Staff',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $mktDept->id,
                    'position_id' => $stfPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'contract',
                    'join_date' => '2023-04-05',
                    'contract_end_date' => '2026-04-04',
                    'email' => 'rina@contohkarya.co.id',
                    'phone' => '0812-6666-0006',
                ],
            ],
            // Regular Employee - Operations
            [
                'email' => 'andi@contoh.localhost',
                'name' => 'Andi Nugroho',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-007',
                    'full_name' => 'Andi Nugroho',
                    'gender' => 'male',
                    'job_title' => 'Operations Supervisor',
                    'branch_id' => $bdgBranch->id,
                    'department_id' => $opsDept->id,
                    'position_id' => $spvPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2022-06-15',
                    'email' => 'andi@contohkarya.co.id',
                    'phone' => '0812-7777-0007',
                ],
            ],
            // Regular Employee - Sales
            [
                'email' => 'maya@contoh.localhost',
                'name' => 'Maya Putri',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-008',
                    'full_name' => 'Maya Putri',
                    'gender' => 'female',
                    'job_title' => 'Sales Staff',
                    'branch_id' => $sbyBranch->id,
                    'department_id' => $salDept->id,
                    'position_id' => $stfPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => '2023-09-01',
                    'email' => 'maya@contohkarya.co.id',
                    'phone' => '0812-8888-0008',
                ],
            ],
            // Junior Employee - Engineering
            [
                'email' => 'dimas@contoh.localhost',
                'name' => 'Dimas Ardian',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-009',
                    'full_name' => 'Dimas Ardian',
                    'gender' => 'male',
                    'job_title' => 'Junior Developer',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $engDept->id,
                    'position_id' => $jsPos->id,
                    'employment_status' => 'active',
                    'employment_type' => 'intern',
                    'join_date' => '2025-01-06',
                    'email' => 'dimas@contohkarya.co.id',
                    'phone' => '0812-9999-0009',
                ],
            ],
            // Archived Employee
            [
                'email' => 'fitri@contoh.localhost',
                'name' => 'Fitri Handayani',
                'role' => UserRole::Employee,
                'employee' => [
                    'employee_code' => 'EMP-010',
                    'full_name' => 'Fitri Handayani',
                    'gender' => 'female',
                    'job_title' => 'HR Staff',
                    'branch_id' => $hoBranch->id,
                    'department_id' => $hrDept->id,
                    'position_id' => $stfPos->id,
                    'employment_status' => 'resigned',
                    'employment_type' => 'permanent',
                    'join_date' => '2021-11-01',
                    'contract_end_date' => '2024-10-31',
                    'email' => 'fitri@contohkarya.co.id',
                    'phone' => '0812-1010-0010',
                    'archived' => true,
                ],
            ],
        ];

        $employees = [];

        foreach ($users as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'tenant_id' => $tenant->id,
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role' => $data['role'],
                ],
            );

            $empData = $data['employee'];
            $isArchived = $empData['archived'] ?? false;
            unset($empData['archived']);

            $employee = Employee::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_code' => $empData['employee_code']],
                [
                    'user_id' => $user->id,
                    ...$empData,
                    'archived_at' => $isArchived ? '2024-11-01' : null,
                ],
            );

            $employees[$data['email']] = $employee;
        }

        $this->seedManagerRelations($employees);
    }

    private function seedManagerRelations(array $employees): void
    {
        $owner = $employees['owner@contoh.localhost'] ?? null;
        $hr = $employees['hr@contoh.localhost'] ?? null;
        $budi = $employees['budi@contoh.localhost'] ?? null;
        $dewi = $employees['dewi@contoh.localhost'] ?? null;
        $eko = $employees['eko@contoh.localhost'] ?? null;
        $rina = $employees['rina@contoh.localhost'] ?? null;
        $andi = $employees['andi@contoh.localhost'] ?? null;
        $maya = $employees['maya@contoh.localhost'] ?? null;
        $dimas = $employees['dimas@contoh.localhost'] ?? null;

        // HR reports to Owner
        if ($hr && $owner) {
            $hr->update(['manager_id' => $owner->id]);
        }

        // Finance Manager reports to Owner
        if ($dewi && $owner) {
            $dewi->update(['manager_id' => $owner->id]);
        }

        // Engineering Manager reports to Owner
        if ($budi && $owner) {
            $budi->update(['manager_id' => $owner->id]);
        }

        // Senior Engineer reports to Engineering Manager
        if ($eko && $budi) {
            $eko->update(['manager_id' => $budi->id]);
        }

        // Junior Developer reports to Engineering Manager
        if ($dimas && $budi) {
            $dimas->update(['manager_id' => $budi->id]);
        }

        // Marketing Staff reports to Owner (no marketing manager yet)
        if ($rina && $owner) {
            $rina->update(['manager_id' => $owner->id]);
        }

        // Ops Supervisor reports to Owner
        if ($andi && $owner) {
            $andi->update(['manager_id' => $owner->id]);
        }

        // Sales Staff reports to Owner
        if ($maya && $owner) {
            $maya->update(['manager_id' => $owner->id]);
        }
    }

    private function seedAttendanceData(Tenant $tenant): void
    {
        $workSchedule = WorkSchedule::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'name' => 'Jam Kerja Reguler'],
            [
                'timezone' => 'Asia/Jakarta',
                'workdays' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                'default_start_time' => '09:00',
                'default_end_time' => '17:00',
                'late_tolerance_minutes' => 15,
                'is_default' => true,
            ],
        );

        $shifts = [
            ['name' => 'Shift Pagi', 'code' => 'PAGI', 'start_time' => '09:00', 'end_time' => '17:00', 'check_in_start_time' => '08:30', 'check_in_end_time' => '09:15', 'break_minutes' => 60, 'is_active' => true],
            ['name' => 'Shift Siang', 'code' => 'SIANG', 'start_time' => '13:00', 'end_time' => '21:00', 'check_in_start_time' => '12:30', 'check_in_end_time' => '13:15', 'break_minutes' => 60, 'is_active' => true],
            ['name' => 'Shift Malam', 'code' => 'MALAM', 'start_time' => '21:00', 'end_time' => '05:00', 'check_in_start_time' => '20:30', 'check_in_end_time' => '21:15', 'break_minutes' => 60, 'is_active' => false],
        ];

        $shiftModels = [];

        foreach ($shifts as $data) {
            $shift = Shift::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $data['code']],
                [
                    'work_schedule_id' => $workSchedule->id,
                    ...$data,
                ],
            );
            $shiftModels[$data['code']] = $shift;
        }

        $pagiShift = $shiftModels['PAGI'];
        $employees = Employee::query()
            ->where('tenant_id', $tenant->id)
            ->active()
            ->get();

        foreach ($employees as $employee) {
            ShiftAssignment::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'shift_id' => $pagiShift->id],
                [
                    'effective_start_date' => '2026-01-01',
                    'effective_end_date' => null,
                    'is_primary' => true,
                ],
            );
        }

        // Sample attendance records (last 5 weekdays)
        $this->seedSampleAttendance($tenant, $employees, $pagiShift);
    }

    private function seedSampleAttendance(Tenant $tenant, $employees, Shift $shift): void
    {
        $startDate = now()->subDays(5)->startOfDay();

        for ($i = 0; $i < 5; $i++) {
            $date = $startDate->copy()->addDays($i);

            // Skip weekends
            if (in_array($date->dayOfWeek, [0, 6])) {
                continue;
            }

            foreach ($employees as $index => $employee) {
                // Skip some employees randomly for variety
                if ($index > 0 && $index % 3 === $i % 3) {
                    continue;
                }

                $clockInHour = rand(8, 9);
                $clockInMinute = rand(0, 45);
                $clockIn = $date->copy()->setHour($clockInHour)->setMinute($clockInMinute);
                $clockOut = $date->copy()->setHour(17)->setMinute(rand(0, 59));

                $lateMinutes = 0;

                if ($clockInHour > 9 || ($clockInHour === 9 && $clockInMinute > 0)) {
                    $shiftStart = $date->copy()->setHour(9)->setMinute(0);
                    $lateMinutes = (int) $shiftStart->diffInMinutes($clockIn);
                }

                $status = $lateMinutes > 15 ? 'late' : 'present';

                AttendanceRecord::query()->updateOrCreate(
                    ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'attendance_date' => $date->toDateString()],
                    [
                        'shift_id' => $shift->id,
                        'clock_in_at' => $clockIn,
                        'clock_out_at' => $clockOut,
                        'status' => $status,
                        'source' => 'web',
                        'late_minutes' => $lateMinutes,
                    ],
                );
            }
        }
    }

    private function seedLeaveData(Tenant $tenant): void
    {
        $leaveTypes = [
            ['code' => 'AL', 'name' => 'Cuti Tahunan', 'description' => 'Cuti tahunan yang dapat diambil setelah masa kerja 1 tahun.', 'default_quota' => 12, 'is_paid' => true, 'allow_carry_forward' => true, 'max_carry_forward' => 6, 'min_days_per_request' => 1, 'max_days_per_request' => null, 'requires_attachment' => false, 'applicable_gender' => 'all', 'is_active' => true],
            ['code' => 'SK', 'name' => 'Cuti Sakit', 'description' => 'Cuti karena alasan kesehatan dengan surat dokter.', 'default_quota' => 14, 'is_paid' => true, 'allow_carry_forward' => false, 'max_carry_forward' => null, 'min_days_per_request' => 1, 'max_days_per_request' => null, 'requires_attachment' => true, 'applicable_gender' => 'all', 'is_active' => true],
            ['code' => 'PM', 'name' => 'Cuti Melahirkan', 'description' => 'Cuti melahirkan untuk karyawan perempuan.', 'default_quota' => 90, 'is_paid' => true, 'allow_carry_forward' => false, 'max_carry_forward' => null, 'min_days_per_request' => 1, 'max_days_per_request' => null, 'requires_attachment' => true, 'applicable_gender' => 'female', 'is_active' => true],
            ['code' => 'PN', 'name' => 'Cuti Pernikahan', 'description' => 'Cuti untuk keperluan pernikahan karyawan.', 'default_quota' => 3, 'is_paid' => true, 'allow_carry_forward' => false, 'max_carry_forward' => null, 'min_days_per_request' => 1, 'max_days_per_request' => 3, 'requires_attachment' => false, 'applicable_gender' => 'all', 'is_active' => true],
            ['code' => 'UD', 'name' => 'Cuti Tidak Dibayar', 'description' => 'Cuti di luar kuota yang tidak dibayar.', 'default_quota' => 30, 'is_paid' => false, 'allow_carry_forward' => false, 'max_carry_forward' => null, 'min_days_per_request' => 1, 'max_days_per_request' => null, 'requires_attachment' => false, 'applicable_gender' => 'all', 'is_active' => true],
        ];

        $leaveTypeModels = [];
        foreach ($leaveTypes as $data) {
            $lt = LeaveType::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'code' => $data['code']],
                $data,
            );
            $leaveTypeModels[$data['code']] = $lt;
        }

        $holidays = [
            ['name' => 'Tahun Baru 2026', 'holiday_date' => '2026-01-01', 'description' => 'Tahun Baru Masehi', 'is_recurring_yearly' => true, 'is_active' => true],
            ['name' => 'Idul Fitri 1447 H (Hari 1)', 'holiday_date' => '2026-03-20', 'description' => 'Hari Raya Idul Fitri', 'is_recurring_yearly' => false, 'is_active' => true],
            ['name' => 'Idul Fitri 1447 H (Hari 2)', 'holiday_date' => '2026-03-21', 'description' => 'Hari Raya Idul Fitri', 'is_recurring_yearly' => false, 'is_active' => true],
            ['name' => 'Hari Buruh', 'holiday_date' => '2026-05-01', 'description' => 'Hari Buruh Internasional', 'is_recurring_yearly' => true, 'is_active' => true],
            ['name' => 'Hari Kemerdekaan RI', 'holiday_date' => '2026-08-17', 'description' => 'Hari Kemerdekaan Republik Indonesia', 'is_recurring_yearly' => true, 'is_active' => true],
            ['name' => 'Hari Natal', 'holiday_date' => '2026-12-25', 'description' => 'Hari Raya Natal', 'is_recurring_yearly' => true, 'is_active' => true],
        ];

        foreach ($holidays as $data) {
            Holiday::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'holiday_date' => $data['holiday_date']],
                $data,
            );
        }

        $employees = Employee::query()
            ->where('tenant_id', $tenant->id)
            ->active()
            ->get();

        $year = (int) now()->year;
        $annualLeave = $leaveTypeModels['AL'];
        $sickLeave = $leaveTypeModels['SK'];
        $unpaidLeave = $leaveTypeModels['UD'];

        foreach ($employees as $employee) {
            LeaveBalance::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'leave_type_id' => $annualLeave->id, 'year' => $year],
                ['opening_balance' => 12, 'current_balance' => 12],
            );
            LeaveBalance::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'leave_type_id' => $sickLeave->id, 'year' => $year],
                ['opening_balance' => 14, 'current_balance' => 14],
            );
            LeaveBalance::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'leave_type_id' => $unpaidLeave->id, 'year' => $year],
                ['opening_balance' => 30, 'current_balance' => 30],
            );
            // Maternity leave only for female employees
            if ($employee->gender === 'female') {
                $maternityLeave = $leaveTypeModels['PM'];
                LeaveBalance::query()->updateOrCreate(
                    ['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'leave_type_id' => $maternityLeave->id, 'year' => $year],
                    ['opening_balance' => 90, 'current_balance' => 90],
                );
            }
        }

        $this->seedSampleLeaveRequests($tenant, $employees, $annualLeave);
    }

    private function seedSampleLeaveRequests(Tenant $tenant, $employees, LeaveType $leaveType): void
    {
        $sampleEmployees = $employees->take(4);

        $e1 = $sampleEmployees->get(0);
        if ($e1) {
            LeaveRequest::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $e1->id, 'start_date' => now()->subDays(10)->format('Y-m-d'), 'end_date' => now()->subDays(9)->format('Y-m-d')],
                [
                    'leave_type_id' => $leaveType->id,
                    'total_days' => 2,
                    'status' => 'approved',
                    'reason' => 'Keperluan keluarga',
                    'submitted_at' => now()->subDays(14),
                    'approved_at' => now()->subDays(13),
                    'approver_id' => $e1->manager_id,
                ],
            );
        }

        $e2 = $sampleEmployees->get(1);
        if ($e2) {
            LeaveRequest::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $e2->id, 'start_date' => now()->addDays(5)->format('Y-m-d'), 'end_date' => now()->addDays(6)->format('Y-m-d')],
                [
                    'leave_type_id' => $leaveType->id,
                    'total_days' => 2,
                    'status' => 'submitted',
                    'reason' => 'Istirahat',
                    'submitted_at' => now(),
                    'approver_id' => $e2->manager_id,
                ],
            );
        }

        $e3 = $sampleEmployees->get(2);
        if ($e3) {
            LeaveRequest::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $e3->id, 'start_date' => now()->subDays(3)->format('Y-m-d'), 'end_date' => now()->subDays(1)->format('Y-m-d')],
                [
                    'leave_type_id' => $leaveType->id,
                    'total_days' => 3,
                    'status' => 'rejected',
                    'reason' => 'Ingin liburan',
                    'submitted_at' => now()->subDays(7),
                    'rejected_at' => now()->subDays(6),
                    'approver_id' => $e3->manager_id,
                    'review_note' => 'Ada project deadline minggu ini.',
                ],
            );
        }

        $e4 = $sampleEmployees->get(3);
        if ($e4) {
            LeaveRequest::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'employee_id' => $e4->id, 'start_date' => now()->addDays(10)->format('Y-m-d'), 'end_date' => now()->addDays(10)->format('Y-m-d')],
                [
                    'leave_type_id' => $leaveType->id,
                    'total_days' => 1,
                    'status' => 'approved',
                    'reason' => 'Urusan pribadi',
                    'submitted_at' => now()->subDays(2),
                    'approved_at' => now()->subDays(1),
                    'approver_id' => $e4->manager_id,
                ],
            );
        }
    }
}
