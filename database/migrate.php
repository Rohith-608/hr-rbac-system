<?php
/**
 * Build the SQLite database from schema.sql and seed demo data.
 *
 * Usage:
 *   php database/migrate.php          # create schema + seed if empty
 *   php database/migrate.php --fresh  # drop the database file and rebuild
 */

require __DIR__ . '/../src/bootstrap.php';

use App\Database;
use App\Auth;
use App\Rbac;

$config = require __DIR__ . '/../config/config.php';
$fresh  = in_array('--fresh', $argv, true);

if ($fresh && is_file($config['db_path'])) {
    Database::disconnect(); // release the handle opened during bootstrap
    @unlink($config['db_path']);
    echo "Removed existing database.\n";
}

$pdo = Database::connect($config['db_path']);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Schema applied.\n";

$existing = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($existing > 0 && !$fresh) {
    echo "Data already present ($existing users). Skipping seed. Use --fresh to rebuild.\n";
    return;
}

// ----- Roles -------------------------------------------------------------
$roles = [
    ['HR',       'hr',       'Human resources — full control, customizes permissions', 1],
    ['Manager',  'manager',  'Team manager — oversees direct reports', 1],
    ['Employee', 'employee', 'Standard employee — self-service access', 1],
];
$roleStmt = $pdo->prepare('INSERT INTO roles (name, slug, description, is_system) VALUES (?, ?, ?, ?)');
foreach ($roles as $r) {
    $roleStmt->execute($r);
}
$roleId = function (string $slug) use ($pdo): int {
    $s = $pdo->prepare('SELECT id FROM roles WHERE slug = ?');
    $s->execute([$slug]);
    return (int) $s->fetchColumn();
};

// ----- Permissions -------------------------------------------------------
$permStmt = $pdo->prepare('INSERT INTO permissions (perm_key, label, perm_group) VALUES (?, ?, ?)');
foreach (Rbac::CATALOGUE as $group => $perms) {
    foreach ($perms as $key => $label) {
        $permStmt->execute([$key, $label, $group]);
    }
}
echo "Roles & permissions seeded.\n";

// ----- Default role -> permission mapping --------------------------------
$allKeys = array_keys(Rbac::flatCatalogue());

$managerPerms = [
    'employee.view', 'attendance.manage', 'attendance.view_team',
    'leave.apply', 'leave.approve', 'payroll.view',
    'timesheet.entry', 'timesheet.view_team', 'team.view', 'performance.view',
];
$employeePerms = [
    'attendance.manage', 'leave.apply', 'payroll.view', 'timesheet.entry',
];

Rbac::setRolePermissions($roleId('hr'), $allKeys);
Rbac::setRolePermissions($roleId('manager'), $managerPerms);
Rbac::setRolePermissions($roleId('employee'), $employeePerms);
echo "Default permission matrix applied.\n";

// ----- Employees + Users -------------------------------------------------
$empStmt = $pdo->prepare(
    'INSERT INTO employees
        (employee_code, first_name, last_name, gender, date_of_birth, phone, address,
         department, designation, date_of_joining, employment_type, base_salary, manager_id, status)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
);
$userStmt = $pdo->prepare(
    'INSERT INTO users (employee_id, username, email, password_hash, role_id, status, must_change_password)
     VALUES (?,?,?,?,?,?,0)'
);

function makeEmployee(PDO $pdo, $empStmt, array $e): int
{
    $empStmt->execute([
        $e['code'], $e['first'], $e['last'], $e['gender'], $e['dob'], $e['phone'], $e['address'],
        $e['dept'], $e['title'], $e['doj'], $e['type'], $e['salary'], $e['manager_id'], 'active',
    ]);
    return (int) $pdo->lastInsertId();
}

// HR
$hrEmp = makeEmployee($pdo, $empStmt, [
    'code' => 'EMP-0001', 'first' => 'Hana', 'last' => 'Reddy', 'gender' => 'Female',
    'dob' => '1988-04-12', 'phone' => '9000000001', 'address' => 'HQ, Chennai',
    'dept' => 'Human Resources', 'title' => 'HR Director', 'doj' => '2018-01-10',
    'type' => 'Full-time', 'salary' => 120000, 'manager_id' => null,
]);
$userStmt->execute([$hrEmp, 'hr', 'hr@peoplehub.test', Auth::hash('Hr@12345'), $roleId('hr'), 'active']);

// Manager
$mgrEmp = makeEmployee($pdo, $empStmt, [
    'code' => 'EMP-0002', 'first' => 'Maya', 'last' => 'Krishnan', 'gender' => 'Female',
    'dob' => '1985-09-22', 'phone' => '9000000002', 'address' => 'Block B, Bangalore',
    'dept' => 'Engineering', 'title' => 'Engineering Manager', 'doj' => '2019-03-15',
    'type' => 'Full-time', 'salary' => 110000, 'manager_id' => null,
]);
$userStmt->execute([$mgrEmp, 'manager', 'manager@peoplehub.test', Auth::hash('Manager@123'), $roleId('manager'), 'active']);

// Employees under the manager
$reports = [
    ['code' => 'EMP-0003', 'first' => 'Arjun', 'last' => 'Nair', 'gender' => 'Male',
     'dob' => '1995-06-01', 'phone' => '9000000003', 'address' => 'Anna Nagar, Chennai',
     'dept' => 'Engineering', 'title' => 'Software Engineer', 'doj' => '2021-07-01',
     'type' => 'Full-time', 'salary' => 70000, 'manager_id' => $mgrEmp,
     'username' => 'employee', 'email' => 'employee@peoplehub.test', 'pass' => 'Employee@123'],
    ['code' => 'EMP-0004', 'first' => 'Sara', 'last' => 'Thomas', 'gender' => 'Female',
     'dob' => '1996-11-19', 'phone' => '9000000004', 'address' => 'Kochi',
     'dept' => 'Engineering', 'title' => 'QA Engineer', 'doj' => '2022-02-14',
     'type' => 'Full-time', 'salary' => 60000, 'manager_id' => $mgrEmp,
     'username' => 'sara', 'email' => 'sara@peoplehub.test', 'pass' => 'Sara@1234'],
];
foreach ($reports as $r) {
    $eid = makeEmployee($pdo, $empStmt, $r);
    $userStmt->execute([$eid, $r['username'], $r['email'], Auth::hash($r['pass']), $roleId('employee'), 'active']);
}

// ----- Sample operational data ------------------------------------------
$today = date('Y-m-d');
$pdo->prepare('INSERT INTO attendance (employee_id, work_date, check_in_at, check_out_at, status) VALUES (?,?,?,?,?)')
    ->execute([$mgrEmp, date('Y-m-d', strtotime('-1 day')), date('Y-m-d 09:05:00', strtotime('-1 day')), date('Y-m-d 18:10:00', strtotime('-1 day')), 'present']);

$lv = $pdo->prepare('INSERT INTO leaves (employee_id, leave_type, start_date, end_date, reason, status) VALUES (?,?,?,?,?,?)');
$lv->execute([$reports ? 3 : 3, 'Casual', date('Y-m-d', strtotime('+3 day')), date('Y-m-d', strtotime('+4 day')), 'Family function', 'pending']);

$ts = $pdo->prepare('INSERT INTO timesheets (employee_id, work_date, project, task, hours, notes) VALUES (?,?,?,?,?,?)');
$ts->execute([3, $today, 'Apollo', 'API integration', 6.5, 'Worked on auth module']);

echo "Demo employees & users seeded.\n";
echo "\nLogin accounts (username / password):\n";
echo "  HR        : hr / Hr@12345\n";
echo "  Manager   : manager / Manager@123\n";
echo "  Employee  : employee / Employee@123\n";
echo "  Employee  : sara / Sara@1234\n";
