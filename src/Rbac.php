<?php

namespace App;

/**
 * Role-based access control helpers. Permissions are resolved per role
 * and cached on the user session so menu rendering and guards stay cheap.
 */
class Rbac
{
    /** Canonical permission catalogue, grouped for the HR management UI. */
    public const CATALOGUE = [
        'Employees' => [
            'employee.view'   => 'View employees',
            'employee.create' => 'Create employees',
            'employee.edit'   => 'Edit employees',
            'employee.delete' => 'Delete employees',
        ],
        'Attendance' => [
            'attendance.manage' => 'Check in / check out (self)',
            'attendance.view_team' => 'View team attendance',
        ],
        'Leave' => [
            'leave.apply'   => 'Apply for leave',
            'leave.approve' => 'Approve / reject leave',
        ],
        'Payroll' => [
            'payroll.view'     => 'View own payslips',
            'payroll.generate' => 'Generate payroll',
        ],
        'Timesheet' => [
            'timesheet.entry'     => 'Log timesheet hours',
            'timesheet.view_team' => 'View team timesheets',
        ],
        'Team & Performance' => [
            'team.view'        => 'View team dashboard',
            'performance.view' => 'View team performance',
        ],
        'Administration' => [
            'role.manage'       => 'Manage roles',
            'permission.manage' => 'Customize role permissions (HR)',
        ],
    ];

    public static function flatCatalogue(): array
    {
        $flat = [];
        foreach (self::CATALOGUE as $group => $perms) {
            foreach ($perms as $key => $label) {
                $flat[$key] = ['label' => $label, 'group' => $group];
            }
        }
        return $flat;
    }

    public static function permissionsForRole(int $roleId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT p.perm_key FROM role_permissions rp
             JOIN permissions p ON p.id = rp.permission_id
             WHERE rp.role_id = ?'
        );
        $stmt->execute([$roleId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function setRolePermissions(int $roleId, array $permKeys): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM role_permissions WHERE role_id = ?')->execute([$roleId]);

        if ($permKeys) {
            $placeholders = implode(',', array_fill(0, count($permKeys), '?'));
            $stmt = $pdo->prepare("SELECT id, perm_key FROM permissions WHERE perm_key IN ($placeholders)");
            $stmt->execute(array_values($permKeys));
            $ids = $stmt->fetchAll(\PDO::FETCH_COLUMN);

            $ins = $pdo->prepare('INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)');
            foreach ($ids as $pid) {
                $ins->execute([$roleId, $pid]);
            }
        }
        $pdo->commit();
    }
}
