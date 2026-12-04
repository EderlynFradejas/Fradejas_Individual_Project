<?php

namespace App\Permissions\V1;

final class Abilities
{
    public const EMPLOYEE_VIEW = 'employee.view';
    public const EMPLOYEE_CREATE = 'employee.create';
    public const EMPLOYEE_UPDATE = 'employee.update';
    public const EMPLOYEE_DELETE = 'employee.delete';

    public const EMPLOYEE_RESTORE = 'employee.restore';
    public const EMPLOYEE_FORCE_DELETE = 'employee.forceDelete';

    public static function all(): array
    {
        return [
            self::EMPLOYEE_VIEW,
            self::EMPLOYEE_CREATE,
            self::EMPLOYEE_UPDATE,
            self::EMPLOYEE_DELETE,
            self::EMPLOYEE_RESTORE,
            self::EMPLOYEE_FORCE_DELETE,
        ];
    }
}
