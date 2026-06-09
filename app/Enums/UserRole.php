<?php

namespace App\Enums;

enum UserRole: string
{
    case PlatformSuperAdmin = 'platform_super_admin';
    case TenantOwner = 'tenant_owner';
    case HrAdmin = 'hr_admin';
    case Manager = 'manager';
    case Employee = 'employee';
}
