<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class EmployeeController
{
    public function index(): void
    {
        require_permission('employee.view');
        $pdo = Database::pdo();

        $search = trim($_GET['q'] ?? '');
        $sql = "SELECT e.*, u.username, u.email, r.name AS role_name,
                       m.first_name AS mgr_first, m.last_name AS mgr_last
                FROM employees e
                LEFT JOIN users u ON u.employee_id = e.id
                LEFT JOIN roles r ON r.id = u.role_id
                LEFT JOIN employees m ON m.id = e.manager_id";
        $params = [];
        if ($search !== '') {
            $sql .= " WHERE e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ? OR e.department LIKE ?";
            $like = "%$search%";
            $params = [$like, $like, $like, $like];
        }
        $sql .= " ORDER BY e.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render('employees/index', [
            'title'     => 'Employees',
            'employees' => $stmt->fetchAll(),
            'search'    => $search,
        ]);
    }

    public function show(): void
    {
        require_permission('employee.view');
        $employee = $this->find((int) ($_GET['id'] ?? 0));
        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect('employees');
        }
        render('employees/show', ['title' => 'Employee Profile', 'employee' => $employee]);
    }

    public function create(): void
    {
        require_permission('employee.create');
        render('employees/form', [
            'title'     => 'Add Employee',
            'employee'  => null,
            'roles'     => $this->roles(),
            'managers'  => $this->managers(),
            'errors'    => [],
            'form'      => [],
        ]);
    }

    public function store(): void
    {
        require_permission('employee.create');
        $data   = $this->input();
        $errors = $this->validate($data, null);

        if ($errors) {
            $this->renderForm(null, $data, $errors, 'Add Employee');
            return;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO employees
                    (employee_code, first_name, last_name, gender, date_of_birth, phone, address,
                     department, designation, date_of_joining, employment_type, base_salary, manager_id, status)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([
                $data['employee_code'], $data['first_name'], $data['last_name'], $data['gender'],
                $data['date_of_birth'], $data['phone'], $data['address'], $data['department'],
                $data['designation'], $data['date_of_joining'], $data['employment_type'],
                $data['base_salary'], $data['manager_id'] ?: null, $data['status'],
            ]);
            $employeeId = (int) $pdo->lastInsertId();

            $pdo->prepare(
                'INSERT INTO users (employee_id, username, email, password_hash, role_id, status, must_change_password)
                 VALUES (?,?,?,?,?,?,?)'
            )->execute([
                $employeeId, $data['username'], $data['email'],
                Auth::hash($data['password']), $data['role_id'], $data['status'],
                isset($_POST['must_change_password']) ? 1 : 0,
            ]);

            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            $errors['general'] = 'Could not save: ' . $e->getMessage();
            $this->renderForm(null, $data, $errors, 'Add Employee');
            return;
        }

        flash('success', "Employee {$data['first_name']} {$data['last_name']} created.");
        redirect('employees');
    }

    public function edit(): void
    {
        require_permission('employee.edit');
        $employee = $this->find((int) ($_GET['id'] ?? 0));
        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect('employees');
        }
        $this->renderForm($employee, $employee, [], 'Edit Employee');
    }

    public function update(): void
    {
        require_permission('employee.edit');
        $id = (int) ($_POST['id'] ?? 0);
        $employee = $this->find($id);
        if (!$employee) {
            flash('error', 'Employee not found.');
            redirect('employees');
        }

        $data   = $this->input();
        $errors = $this->validate($data, $id);
        if ($errors) {
            $merged = array_merge($employee, $data, ['id' => $id]);
            $this->renderForm($employee, $merged, $errors, 'Edit Employee');
            return;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE employees SET employee_code=?, first_name=?, last_name=?, gender=?, date_of_birth=?,
                    phone=?, address=?, department=?, designation=?, date_of_joining=?, employment_type=?,
                    base_salary=?, manager_id=?, status=? WHERE id=?'
            )->execute([
                $data['employee_code'], $data['first_name'], $data['last_name'], $data['gender'],
                $data['date_of_birth'], $data['phone'], $data['address'], $data['department'],
                $data['designation'], $data['date_of_joining'], $data['employment_type'],
                $data['base_salary'], $data['manager_id'] ?: null, $data['status'], $id,
            ]);

            // User account: update credentials, change password only if provided.
            $userId = (int) ($employee['user_id'] ?? 0);
            if ($userId) {
                $pdo->prepare('UPDATE users SET username=?, email=?, role_id=?, status=? WHERE id=?')
                    ->execute([$data['username'], $data['email'], $data['role_id'], $data['status'], $userId]);
                if (!empty($data['password'])) {
                    $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')
                        ->execute([Auth::hash($data['password']), $userId]);
                }
            }
            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            $errors['general'] = 'Could not update: ' . $e->getMessage();
            $merged = array_merge($employee, $data, ['id' => $id]);
            $this->renderForm($employee, $merged, $errors, 'Edit Employee');
            return;
        }

        flash('success', 'Employee updated successfully.');
        redirect('employees');
    }

    public function delete(): void
    {
        require_permission('employee.delete');
        $id = (int) ($_POST['id'] ?? 0);
        $self = Auth::user()['employee_id'] ?? null;
        if ($id === (int) $self) {
            flash('error', 'You cannot delete your own record.');
            redirect('employees');
        }
        Database::pdo()->prepare('DELETE FROM employees WHERE id = ?')->execute([$id]);
        flash('success', 'Employee removed.');
        redirect('employees');
    }

    // ---- helpers --------------------------------------------------------

    private function input(): array
    {
        return [
            'employee_code'   => trim($_POST['employee_code'] ?? ''),
            'first_name'      => trim($_POST['first_name'] ?? ''),
            'last_name'       => trim($_POST['last_name'] ?? ''),
            'gender'          => trim($_POST['gender'] ?? ''),
            'date_of_birth'   => trim($_POST['date_of_birth'] ?? ''),
            'phone'           => trim($_POST['phone'] ?? ''),
            'address'         => trim($_POST['address'] ?? ''),
            'department'      => trim($_POST['department'] ?? ''),
            'designation'     => trim($_POST['designation'] ?? ''),
            'date_of_joining' => trim($_POST['date_of_joining'] ?? ''),
            'employment_type' => trim($_POST['employment_type'] ?? ''),
            'base_salary'     => (float) ($_POST['base_salary'] ?? 0),
            'manager_id'      => (int) ($_POST['manager_id'] ?? 0),
            'status'          => trim($_POST['status'] ?? 'active'),
            'username'        => trim($_POST['username'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'password'        => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? '',
            'role_id'         => (int) ($_POST['role_id'] ?? 0),
        ];
    }

    private function validate(array $d, ?int $id): array
    {
        $errors = [];
        $required = [
            'employee_code' => 'Employee code', 'first_name' => 'First name', 'last_name' => 'Last name',
            'department' => 'Department', 'designation' => 'Designation', 'date_of_joining' => 'Date of joining',
            'username' => 'Username', 'email' => 'Email', 'role_id' => 'Role',
        ];
        foreach ($required as $field => $label) {
            if (empty($d[$field])) {
                $errors[$field] = "$label is required.";
            }
        }

        if ($d['email'] && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($d['phone'] && !preg_match('/^[0-9+\-\s]{7,15}$/', $d['phone'])) {
            $errors['phone'] = 'Enter a valid phone number.';
        }

        $pdo = Database::pdo();
        // Uniqueness checks (exclude current record on edit).
        foreach ([['employee_code', 'employees', 'employee code'], ] as [$field, $table, $label]) {
            $sql = "SELECT COUNT(*) FROM employees WHERE employee_code = ?" . ($id ? " AND id <> ?" : "");
            $stmt = $pdo->prepare($sql);
            $stmt->execute($id ? [$d['employee_code'], $id] : [$d['employee_code']]);
            if ($stmt->fetchColumn() > 0) {
                $errors['employee_code'] = 'This employee code is already taken.';
            }
        }
        $userExclude = '';
        $uParams = [$d['username'], $d['email']];
        if ($id) {
            $userExclude = ' AND employee_id <> ?';
            $uParams[] = $id;
        }
        $u = $pdo->prepare("SELECT username, email FROM users WHERE (username = ? OR email = ?)$userExclude");
        $u->execute($uParams);
        foreach ($u->fetchAll() as $row) {
            if (strcasecmp($row['username'], $d['username']) === 0) {
                $errors['username'] = 'This username is already taken.';
            }
            if (strcasecmp($row['email'], $d['email']) === 0) {
                $errors['email'] = 'This email is already registered.';
            }
        }

        // Password: required on create, optional on edit.
        $policy = config('password_policy');
        if (!$id || $d['password'] !== '') {
            $pwErrors = Auth::validatePassword($d['password'], $policy);
            if ($pwErrors) {
                $errors['password'] = $pwErrors[0];
            } elseif ($d['password'] !== $d['password_confirmation']) {
                $errors['password_confirmation'] = 'Passwords do not match.';
            }
        }

        return $errors;
    }

    private function renderForm(?array $employee, array $form, array $errors, string $title): void
    {
        render('employees/form', [
            'title'    => $title,
            'employee' => $employee,
            'roles'    => $this->roles(),
            'managers' => $this->managers($employee['id'] ?? null),
            'errors'   => $errors,
            'form'     => $form,
        ]);
    }

    private function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT e.*, u.id AS user_id, u.username, u.email, u.role_id, u.must_change_password,
                    r.name AS role_name, m.first_name AS mgr_first, m.last_name AS mgr_last
             FROM employees e
             LEFT JOIN users u ON u.employee_id = e.id
             LEFT JOIN roles r ON r.id = u.role_id
             LEFT JOIN employees m ON m.id = e.manager_id
             WHERE e.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    private function roles(): array
    {
        return Database::pdo()->query('SELECT id, name FROM roles ORDER BY id')->fetchAll();
    }

    private function managers(?int $excludeId = null): array
    {
        $sql = "SELECT e.id, e.first_name, e.last_name, e.designation
                FROM employees e JOIN users u ON u.employee_id = e.id
                JOIN roles r ON r.id = u.role_id
                WHERE r.slug IN ('manager','hr')";
        $params = [];
        if ($excludeId) {
            $sql .= ' AND e.id <> ?';
            $params[] = $excludeId;
        }
        $sql .= ' ORDER BY e.first_name';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
