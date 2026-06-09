<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $hrAdmin;
    private User $manager;
    private User $employee;
    private Employee $managerEmp;
    private Employee $regularEmp;
    private WorkSchedule $schedule;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create([
            'name' => 'Test Corp',
            'slug' => 'test-corp',
            'subdomain' => 'test',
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

        $this->managerEmp = Employee::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->manager->id,
            'employee_code' => 'MGR-001',
            'full_name' => 'Manager One',
            'employment_status' => 'active',
        ]);

        $this->regularEmp = Employee::factory()->create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->employee->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'Employee One',
            'employment_status' => 'active',
            'manager_id' => $this->managerEmp->id,
        ]);

        $this->schedule = WorkSchedule::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Default',
            'default_start_time' => '09:00',
            'default_end_time' => '17:00',
            'late_tolerance_minutes' => 15,
            'is_default' => true,
        ]);

        $this->shift = Shift::factory()->create([
            'tenant_id' => $this->tenant->id,
            'work_schedule_id' => $this->schedule->id,
            'name' => 'Shift Pagi',
            'code' => 'PAGI',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_active' => true,
        ]);
    }

    public function test_crud_shift(): void
    {
        $this->actingAs($this->hrAdmin);

        // Create
        $response = $this->post('/app/admin/shifts', [
            'name' => 'Shift Baru',
            'code' => 'BARU',
            'start_time' => '08:00',
            'end_time' => '16:00',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shifts', ['code' => 'BARU', 'tenant_id' => $this->tenant->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'shift.created']);

        // Update
        $shift = Shift::query()->where('code', 'BARU')->first();
        $response = $this->patch("/app/admin/shifts/{$shift->id}", [
            'name' => 'Shift Diperbarui',
            'code' => 'BARU',
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shifts', ['name' => 'Shift Diperbarui']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'shift.updated']);

        // Delete
        $response = $this->delete("/app/admin/shifts/{$shift->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('shifts', ['id' => $shift->id]);
    }

    public function test_assign_shift_to_employee(): void
    {
        $this->actingAs($this->hrAdmin);

        $response = $this->post('/app/admin/shift-assignments', [
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'effective_start_date' => '2026-01-01',
            'is_primary' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shift_assignments', [
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'tenant_id' => $this->tenant->id,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'shift_assignment.created']);
    }

    public function test_employee_can_check_in(): void
    {
        $this->actingAs($this->employee);

        ShiftAssignment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'effective_start_date' => '2020-01-01',
            'is_primary' => true,
        ]);

        $response = $this->post('/app/employee/attendance/clock-in');

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertEquals(1, AttendanceRecord::count());
        $record = AttendanceRecord::first();
        $this->assertEquals($this->regularEmp->id, $record->employee_id);
        $this->assertNotNull($record->clock_in_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'attendance.clock_in']);
    }

    public function test_employee_cannot_double_check_in(): void
    {
        $this->actingAs($this->employee);

        ShiftAssignment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'effective_start_date' => '2020-01-01',
            'is_primary' => true,
        ]);

        // First check-in
        $this->post('/app/employee/attendance/clock-in');

        // Second check-in should fail
        $response = $this->post('/app/employee/attendance/clock-in');
        $response->assertRedirect();

        $this->assertEquals(1, AttendanceRecord::count());
    }

    public function test_employee_can_check_out(): void
    {
        ShiftAssignment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'effective_start_date' => '2020-01-01',
            'is_primary' => true,
        ]);

        $service = app(\App\Services\AttendanceService::class);

        // Check-in
        $inRecord = $service->clockIn($this->regularEmp);
        $this->assertNotNull($inRecord->clock_in_at);

        // Check-out
        $outRecord = $service->clockOut($this->regularEmp);
        $this->assertNotNull($outRecord->clock_out_at, 'clock_out_at should be set');
    }

    public function test_status_late_when_check_in_after_tolerance(): void
    {
        $this->actingAs($this->employee);

        ShiftAssignment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'shift_id' => $this->shift->id,
            'effective_start_date' => '2020-01-01',
            'is_primary' => true,
        ]);

        // Check-in late: 9:30 when shift starts at 9:00 with 15 min tolerance
        $lateTime = now()->setTime(9, 30);
        $this->travelTo($lateTime);

        $this->post('/app/employee/attendance/clock-in');

        $record = AttendanceRecord::query()->first();
        $this->assertEquals('late', $record->status);
        $this->assertGreaterThan(0, $record->late_minutes);
    }

    public function test_tenant_isolation(): void
    {
        $otherTenant = Tenant::factory()->create(['subdomain' => 'other']);
        $otherUser = User::factory()->create([
            'tenant_id' => $otherTenant->id,
            'role' => UserRole::HrAdmin,
        ]);

        $this->actingAs($otherUser);

        // Should not see shift from first tenant
        $response = $this->get('/app/admin/work-schedules');
        $response->assertOk();

        // Cannot access shift from other tenant
        $response = $this->patch("/app/admin/shifts/{$this->shift->id}", [
            'name' => 'Hacked',
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);
        $response->assertNotFound();
    }

    public function test_rbac_hr_admin_can_monitor_attendance(): void
    {
        $this->actingAs($this->hrAdmin);

        $response = $this->get('/app/admin/attendance');

        $response->assertOk();
    }

    public function test_rbac_manager_can_see_direct_reports(): void
    {
        $this->actingAs($this->manager);

        // Create attendance for direct report
        AttendanceRecord::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
        ]);

        $response = $this->get('/app/admin/attendance');

        $response->assertOk();
    }

    public function test_rbac_employee_cannot_access_admin_monitor(): void
    {
        $this->actingAs($this->employee);

        $response = $this->get('/app/admin/attendance');

        $response->assertForbidden();
    }

    public function test_smoke_employee_self_service_attendance(): void
    {
        $this->actingAs($this->employee);

        $response = $this->get('/app/employee/attendance');

        $response->assertOk();
    }

    public function test_smoke_admin_attendance_monitor(): void
    {
        $this->actingAs($this->hrAdmin);

        $response = $this->get('/app/admin/attendance');

        $response->assertOk();
    }

    public function test_employee_only_sees_own_records(): void
    {
        $this->actingAs($this->employee);

        // Create attendance for another employee
        AttendanceRecord::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->managerEmp->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
        ]);

        $response = $this->get('/app/employee/attendance');

        $response->assertOk();
        $props = $response->inertiaProps();
        // History should be empty (no records for this employee)
        $this->assertEmpty($props['history']);
    }

    public function test_manual_adjustment_by_hr_admin(): void
    {
        $this->actingAs($this->hrAdmin);

        $record = AttendanceRecord::factory()->create([
            'tenant_id' => $this->tenant->id,
            'employee_id' => $this->regularEmp->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'absent',
            'source' => 'web',
        ]);

        $response = $this->post("/app/admin/attendance/{$record->id}/adjust", [
            'status' => 'present',
            'notes' => 'Disetujui oleh HR',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('attendance_records', [
            'id' => $record->id,
            'status' => 'present',
            'source' => 'manual_adjustment',
            'adjusted_by' => $this->hrAdmin->id,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'attendance.adjusted']);
    }
}
