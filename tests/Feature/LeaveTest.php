<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Holiday;
use App\Models\Tenant;
use App\Models\User;
use App\Services\LeaveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $hrAdmin;
    private User $manager;
    private User $employee;
    private Employee $hrAdminEmp;
    private Employee $managerEmp;
    private Employee $regularEmp;
    private LeaveType $annualLeave;
    private LeaveType $sickLeave;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create([
            'name' => 'Test Corp',
            'slug' => 'test-corp',
            'subdomain' => 'test-leave',
            'status' => 'active',
            'timezone' => 'Asia/Jakarta',
        ]);

        $this->hrAdmin = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'role' => UserRole::HrAdmin,
        ]);

        $this->manager = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'role' => UserRole::Manager,
        ]);

        $this->employee = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'role' => UserRole::Employee,
        ]);

        $this->hrAdminEmp = Employee::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->hrAdmin->id,
            'employee_code' => 'HR-001',
            'full_name' => 'HR Admin',
            'employment_status' => 'active',
        ]);

        $this->managerEmp = Employee::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->manager->id,
            'employee_code' => 'MGR-002',
            'full_name' => 'Manager Two',
            'employment_status' => 'active',
        ]);

        $this->regularEmp = Employee::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->employee->id,
            'employee_code' => 'EMP-002',
            'full_name' => 'Employee Two',
            'employment_status' => 'active',
            'manager_id' => $this->managerEmp->id,
        ]);

        $this->annualLeave = LeaveType::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Cuti Tahunan',
            'code' => 'AL',
            'default_quota' => 12,
            'is_paid' => true,
            'is_active' => true,
        ]);

        $this->sickLeave = LeaveType::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Cuti Sakit',
            'code' => 'SK',
            'default_quota' => 14,
            'is_paid' => true,
            'is_active' => true,
        ]);
    }

    // ======= Epic 1: Leave Type CRUD =======

    public function test_crud_leave_type(): void
    {
        $this->actingAs($this->hrAdmin);

        // Create
        $response = $this->post('/app/admin/leave-types', [
            'name' => 'Cuti Khusus',
            'code' => 'CK',
            'default_quota' => 5,
            'is_paid' => true,
            'applicable_gender' => 'all',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_types', ['code' => 'CK', 'tenant_id' => $this->tenant->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_type.created']);

        // Update
        $leaveType = LeaveType::query()->where('code', 'CK')->first();
        $response = $this->patch("/app/admin/leave-types/{$leaveType->id}", [
            'name' => 'Cuti Khusus Diperbarui',
            'code' => 'CK',
            'applicable_gender' => 'all',
            'default_quota' => 10,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_types', ['name' => 'Cuti Khusus Diperbarui']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_type.updated']);

        // Delete
        $response = $this->delete("/app/admin/leave-types/{$leaveType->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('leave_types', ['id' => $leaveType->id]);
    }

    // ======= Epic 1: Holiday CRUD =======

    public function test_crud_holiday(): void
    {
        $this->actingAs($this->hrAdmin);

        // Create
        $response = $this->post('/app/admin/holidays', [
            'name' => 'Tahun Baru',
            'holiday_date' => '2026-01-01',
            'is_recurring_yearly' => true,
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('holidays', ['name' => 'Tahun Baru', 'tenant_id' => $this->tenant->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'holiday.created']);

        // Update
        $holiday = Holiday::query()->where('name', 'Tahun Baru')->first();
        $response = $this->patch("/app/admin/holidays/{$holiday->id}", [
            'name' => 'Tahun Baru 2026',
            'holiday_date' => '2026-01-01',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('holidays', ['name' => 'Tahun Baru 2026']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'holiday.updated']);

        // Delete
        $response = $this->delete("/app/admin/holidays/{$holiday->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    // ======= Epic 2: Leave Balance Adjustment =======

    public function test_adjust_leave_balance(): void
    {
        $this->actingAs($this->hrAdmin);

        $balance = LeaveBalance::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'year' => (int) now()->year,
            'opening_balance' => 12,
            'current_balance' => 12,
        ]);

        $response = $this->post("/app/admin/leave-balances/{$balance->id}/adjust", [
            'amount' => 5,
            'notes' => 'Bonus dari manajemen',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_balances', [
            'id' => $balance->id,
            'adjustment' => 5.0,
            'current_balance' => 17.0,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_balance.adjusted']);
    }

    public function test_ensure_balance_creates_opening_balance(): void
    {
        $service = app(LeaveService::class);

        $balance = $service->ensureBalance($this->regularEmp, $this->annualLeave, 2026);

        $this->assertNotNull($balance);
        $this->assertEquals(12, $balance->current_balance);
        $this->assertDatabaseHas('leave_balance_ledgers', [
            'leave_balance_id' => $balance->id,
            'action' => 'opening_balance',
        ]);
    }

    // ======= Epic 3 & 4: Submit Leave Request =======

    public function test_submit_leave_request(): void
    {
        $this->actingAs($this->employee);

        $response = $this->post('/app/employee/leave/request', [
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(9)->format('Y-m-d'),
            'reason' => 'Liburan keluarga',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'status' => 'submitted',
            'approver_id' => $this->managerEmp->id,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_request.submitted']);
    }

    public function test_cannot_submit_without_sufficient_balance(): void
    {
        $this->actingAs($this->employee);

        // Create balance with only 1 day left
        LeaveBalance::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'year' => (int) now()->year,
            'opening_balance' => 1,
            'current_balance' => 1,
        ]);

        // Request 5 days
        $response = $this->post('/app/employee/leave/request', [
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(11)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        // Only the draft should exist, not submitted
        $this->assertDatabaseMissing('leave_requests', ['status' => 'submitted']);
    }

    // ======= Epic 4: Cancel Leave Request =======

    public function test_cancel_leave_request(): void
    {
        $this->actingAs($this->employee);

        // Submit a request first
        $leaveRequest = LeaveRequest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(5)->format('Y-m-d'),
            'total_days' => 1,
            'status' => 'submitted',
            'approver_id' => $this->managerEmp->id,
        ]);

        $response = $this->post("/app/employee/leave/{$leaveRequest->id}/cancel");

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', ['id' => $leaveRequest->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_request.cancelled']);
    }

    // ======= Epic 5: Approve Leave Request =======

    public function test_approve_leave_request_deducts_balance(): void
    {
        $this->actingAs($this->hrAdmin);

        $service = app(LeaveService::class);
        $service->ensureBalance($this->regularEmp, $this->annualLeave, (int) now()->year);

        $leaveRequest = LeaveRequest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(4)->format('Y-m-d'),
            'total_days' => 2,
            'status' => 'submitted',
            'approver_id' => $this->managerEmp->id,
        ]);

        $response = $this->post("/app/admin/leave-inbox/{$leaveRequest->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', ['id' => $leaveRequest->id, 'status' => 'approved', 'approved_at' => now()]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_request.approved']);

        // Balance should be deducted
        $balance = LeaveBalance::query()
            ->where('employee_id', $this->regularEmp->id)
            ->where('leave_type_id', $this->annualLeave->id)
            ->first();

        $this->assertEquals(10.0, $balance->current_balance);
        $this->assertEquals(2.0, $balance->used_balance);
    }

    public function test_reject_leave_request(): void
    {
        $this->actingAs($this->hrAdmin);

        $leaveRequest = LeaveRequest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'total_days' => 1,
            'status' => 'submitted',
            'approver_id' => $this->managerEmp->id,
        ]);

        $response = $this->post("/app/admin/leave-inbox/{$leaveRequest->id}/reject", [
            'review_note' => 'Tidak disetujui karena ada deadline.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'rejected',
            'review_note' => 'Tidak disetujui karena ada deadline.',
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'leave_request.rejected']);
    }

    // ======= Epic 9: Tenant Isolation =======

    public function test_tenant_isolation_leave_domain(): void
    {
        $otherTenant = Tenant::factory()->create(['subdomain' => 'other-leave']);
        $otherUser = User::factory()->create([
            'tenant_id' => $otherTenant->id,
            'role' => UserRole::HrAdmin,
        ]);

        $this->actingAs($otherUser);

        // Cannot access leave type from first tenant
        $response = $this->patch("/app/admin/leave-types/{$this->annualLeave->id}", [
            'name' => 'Hacked',
            'default_quota' => 99,
        ]);
        $response->assertNotFound();

        // Cannot access holiday from first tenant
        $holiday = Holiday::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Test Holiday',
            'holiday_date' => '2026-07-01',
        ]);
        $response = $this->patch("/app/admin/holidays/{$holiday->id}", [
            'name' => 'Hacked Holiday',
            'holiday_date' => '2026-07-01',
        ]);
        $response->assertNotFound();
    }

    // ======= Epic 9: RBAC =======

    public function test_rbac_employee_cannot_access_admin_leave_pages(): void
    {
        $this->actingAs($this->employee);

        $response = $this->get('/app/admin/leave-types');
        $response->assertForbidden();

        $response = $this->get('/app/admin/holidays');
        $response->assertForbidden();

        $response = $this->get('/app/admin/leave-balances');
        $response->assertForbidden();

        $response = $this->get('/app/admin/leave-inbox');
        $response->assertForbidden();
    }

    public function test_rbac_manager_can_access_inbox(): void
    {
        $this->actingAs($this->manager);

        $response = $this->get('/app/admin/leave-inbox');
        $response->assertOk();
    }

    public function test_rbac_hr_admin_can_manage_all_leave(): void
    {
        $this->actingAs($this->hrAdmin);

        $response = $this->get('/app/admin/leave-types');
        $response->assertOk();

        $response = $this->get('/app/admin/holidays');
        $response->assertOk();

        $response = $this->get('/app/admin/leave-balances');
        $response->assertOk();

        $response = $this->get('/app/admin/leave-inbox');
        $response->assertOk();
    }

    // ======= Epic 9: Smoke Tests =======

    public function test_smoke_employee_leave_balance(): void
    {
        $this->actingAs($this->employee);

        $response = $this->get('/app/employee/leave/balance');
        $response->assertOk();
    }

    public function test_smoke_employee_leave_history(): void
    {
        $this->actingAs($this->employee);

        $response = $this->get('/app/employee/leave/history');
        $response->assertOk();
    }

    public function test_smoke_manager_approval_inbox(): void
    {
        $this->actingAs($this->manager);

        $response = $this->get('/app/admin/leave-inbox');
        $response->assertOk();
    }

    // ======= Fallback Approver =======

    public function test_approver_fallback_when_no_manager(): void
    {
        $this->actingAs($this->employee);

        // Remove manager
        $this->regularEmp->update(['manager_id' => null]);

        $response = $this->post('/app/employee/leave/request', [
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(7)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->regularEmp->id,
            'status' => 'submitted',
            'approver_id' => $this->hrAdminEmp->id, // falls back to HR admin
        ]);
    }

    // ======= Employee only sees own requests =======

    public function test_employee_only_sees_own_leave_requests(): void
    {
        $this->actingAs($this->employee);

        // Another employee's request
        LeaveRequest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->managerEmp->id,
            'leave_type_id' => $this->annualLeave->id,
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(5)->format('Y-m-d'),
            'total_days' => 1,
            'status' => 'submitted',
        ]);

        $response = $this->get('/app/employee/leave/history');
        $response->assertOk();

        $props = $response->inertiaProps();
        $this->assertEmpty($props['requests']);
    }
}
