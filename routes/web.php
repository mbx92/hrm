<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PendingActivationController;
use App\Http\Controllers\Platform\DashboardController as PlatformDashboardController;
use App\Http\Controllers\Platform\PlanController as PlatformPlanController;
use App\Http\Controllers\Platform\TenantController as PlatformTenantController;
use App\Http\Controllers\Tenant\AdminDashboardController;
use App\Http\Controllers\Tenant\AttendanceController;
use App\Http\Controllers\Tenant\BillingController;
use App\Http\Controllers\Tenant\BranchController;
use App\Http\Controllers\Tenant\CompanyProfileController;
use App\Http\Controllers\Tenant\DepartmentController;
use App\Http\Controllers\Tenant\EmployeeController;
use App\Http\Controllers\Tenant\EmployeeDashboardController;
use App\Http\Controllers\Tenant\HolidayController;
use App\Http\Controllers\Tenant\LeaveController;
use App\Http\Controllers\Tenant\LeaveTypeController;
use App\Http\Controllers\Tenant\PositionController;
use App\Http\Controllers\Tenant\ShiftAssignmentController;
use App\Http\Controllers\Tenant\SignupController;
use App\Http\Controllers\Tenant\WorkScheduleController;
use App\Http\Middleware\EnsurePlatformUser;
use App\Http\Middleware\EnsureTenantUser;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

// Override Fortify login to return proper HTTP status on failure
Route::post('login', [LoginController::class, 'store'])->middleware('throttle:login');

Route::get('signup', [SignupController::class, 'create'])->name('tenant.signup');
Route::post('signup', [SignupController::class, 'store'])->name('tenant.signup.store');

Route::middleware(['auth'])->group(function () {
    Route::prefix('app')->name('tenant.')->middleware([EnsureTenantUser::class])->group(function () {
        Route::get('activation-pending', PendingActivationController::class)->name('activation.pending');
    });
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('platform')->name('platform.')->middleware([EnsurePlatformUser::class])->group(function () {
        Route::get('dashboard', PlatformDashboardController::class)->name('dashboard');
        Route::get('tenants', [PlatformTenantController::class, 'index'])->name('tenants.index');
        Route::post('tenants', [PlatformTenantController::class, 'store'])->name('tenants.store');
        Route::patch('tenants/{tenant}', [PlatformTenantController::class, 'update'])->name('tenants.update');
        Route::post('tenants/{tenant}/activate', [PlatformTenantController::class, 'activate'])->name('tenants.activate');
        Route::get('plans', [PlatformPlanController::class, 'index'])->name('plans.index');
        Route::post('plans', [PlatformPlanController::class, 'store'])->name('plans.store');
        Route::patch('plans/{plan}', [PlatformPlanController::class, 'update'])->name('plans.update');
        Route::delete('plans/{plan}', [PlatformPlanController::class, 'destroy'])->name('plans.destroy');
    });

    Route::prefix('app')->name('tenant.')->middleware([EnsureTenantUser::class])->group(function () {
        Route::get('employee/dashboard', EmployeeDashboardController::class)->name('employee.dashboard');
            Route::get('employee/attendance', [AttendanceController::class, 'index'])->name('employee.attendance');
            Route::post('employee/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('employee.attendance.clock-in');
            Route::post('employee/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('employee.attendance.clock-out');
            Route::get('employee/leave/balance', [LeaveController::class, 'employeeBalance'])->name('employee.leave.balance');
            Route::get('employee/leave/history', [LeaveController::class, 'employeeHistory'])->name('employee.leave.history');
            Route::post('employee/leave/request', [LeaveController::class, 'storeRequest'])->name('employee.leave.request');
            Route::post('employee/leave/{leaveRequest}/cancel', [LeaveController::class, 'cancelRequest'])->name('employee.leave.cancel');

        Route::prefix('admin')->name('admin.')->middleware(['tenant.admin'])->group(function () {
            Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('billing', [BillingController::class, 'show'])->name('billing');
            Route::post('billing/plan', [BillingController::class, 'selectPlan'])->name('billing.plan');
            Route::post('billing/{invoice}/payment-reference', [BillingController::class, 'submitPayment'])->name('billing.payment-reference');
            Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
            Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
            Route::post('employees', [EmployeeController::class, 'store'])->name('employees.store');
            Route::get('employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
            Route::get('employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
            Route::patch('employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
            Route::post('employees/{employee}/archive', [EmployeeController::class, 'archive'])->name('employees.archive');
            Route::post('employees/{employee}/unarchive', [EmployeeController::class, 'unarchive'])->name('employees.unarchive');
            Route::get('company-profile', [CompanyProfileController::class, 'show'])->name('company-profile');
            Route::patch('company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');
            Route::get('branches', [BranchController::class, 'index'])->name('branches');
            Route::post('branches', [BranchController::class, 'store'])->name('branches.store');
            Route::patch('branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
            Route::delete('branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');
            Route::get('departments', [DepartmentController::class, 'index'])->name('departments');
            Route::post('departments', [DepartmentController::class, 'store'])->name('departments.store');
            Route::patch('departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
            Route::patch('departments/{department}/toggle-active', [DepartmentController::class, 'toggleActive'])->name('departments.toggle-active');
            Route::delete('departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
            Route::get('positions', [PositionController::class, 'index'])->name('positions');
            Route::post('positions', [PositionController::class, 'store'])->name('positions.store');
            Route::patch('positions/{position}', [PositionController::class, 'update'])->name('positions.update');
            Route::patch('positions/{position}/toggle-active', [PositionController::class, 'toggleActive'])->name('positions.toggle-active');
            Route::delete('positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');
            Route::get('work-schedules', [WorkScheduleController::class, 'index'])->name('work-schedules');
            Route::post('work-schedules', [WorkScheduleController::class, 'store'])->name('work-schedules.store');
            Route::patch('work-schedules/{workSchedule}', [WorkScheduleController::class, 'update'])->name('work-schedules.update');
            Route::delete('work-schedules/{workSchedule}', [WorkScheduleController::class, 'destroy'])->name('work-schedules.destroy');
            Route::post('shifts', [WorkScheduleController::class, 'storeShift'])->name('shifts.store');
            Route::patch('shifts/{shift}', [WorkScheduleController::class, 'updateShift'])->name('shifts.update');
            Route::delete('shifts/{shift}', [WorkScheduleController::class, 'destroyShift'])->name('shifts.destroy');
            Route::patch('shifts/{shift}/toggle-active', [WorkScheduleController::class, 'toggleShiftActive'])->name('shifts.toggle-active');
            Route::get('shift-assignments', [ShiftAssignmentController::class, 'index'])->name('shift-assignments');
            Route::post('shift-assignments', [ShiftAssignmentController::class, 'store'])->name('shift-assignments.store');
            Route::patch('shift-assignments/{shiftAssignment}', [ShiftAssignmentController::class, 'update'])->name('shift-assignments.update');
            Route::delete('shift-assignments/{shiftAssignment}', [ShiftAssignmentController::class, 'destroy'])->name('shift-assignments.destroy');
            Route::get('attendance', [AttendanceController::class, 'monitor'])->name('attendance');
            Route::post('attendance/{attendanceRecord}/adjust', [AttendanceController::class, 'adjust'])->name('attendance.adjust');
            Route::get('leave-types', [LeaveTypeController::class, 'index'])->name('leave-types');
            Route::post('leave-types', [LeaveTypeController::class, 'store'])->name('leave-types.store');
            Route::patch('leave-types/{leaveType}', [LeaveTypeController::class, 'update'])->name('leave-types.update');
            Route::delete('leave-types/{leaveType}', [LeaveTypeController::class, 'destroy'])->name('leave-types.destroy');
            Route::get('holidays', [HolidayController::class, 'index'])->name('holidays');
            Route::post('holidays', [HolidayController::class, 'store'])->name('holidays.store');
            Route::patch('holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
            Route::delete('holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
            Route::get('leave-balances', [LeaveController::class, 'balanceList'])->name('leave-balances');
            Route::post('leave-balances/{balance}/adjust', [LeaveController::class, 'adjustBalance'])->name('leave-balances.adjust');
            Route::get('leave-inbox', [LeaveController::class, 'managerInbox'])->name('leave-inbox');
            Route::post('leave-inbox/{leaveRequest}/approve', [LeaveController::class, 'approveRequest'])->name('leave-inbox.approve');
            Route::post('leave-inbox/{leaveRequest}/reject', [LeaveController::class, 'rejectRequest'])->name('leave-inbox.reject');
        });
    });
});
