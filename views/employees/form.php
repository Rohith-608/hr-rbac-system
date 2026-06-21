<?php
$isEdit = $employee !== null;
$action = $isEdit ? url('employees/update') : url('employees/store');
$val = function (string $key, $default = '') use ($form) {
    return e((string) ($form[$key] ?? $default));
};
$err = function (string $key) use ($errors) {
    return isset($errors[$key]) ? '<div class="field-error">' . e($errors[$key]) . '</div>' : '';
};
$tabError = function (array $keys) use ($errors) {
    foreach ($keys as $k) { if (isset($errors[$k])) return ' has-error'; }
    return '';
};
?>

<div class="card panel">
    <div class="card-body">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form id="employeeForm" method="post" action="<?= $action ?>" novalidate>
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $employee['id'] ?>"><?php endif; ?>

            <ul class="nav nav-tabs form-tabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active<?= $tabError(['first_name','last_name','employee_code','gender','date_of_birth','phone','address']) ?>"
                            data-bs-toggle="tab" data-bs-target="#tab-basic" type="button">
                        <i class="bi bi-person-vcard"></i> Basic Details
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link<?= $tabError(['department','designation','date_of_joining','employment_type','base_salary','status']) ?>"
                            data-bs-toggle="tab" data-bs-target="#tab-account" type="button">
                        <i class="bi bi-briefcase"></i> Account Details
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link<?= $tabError(['username','email','password','password_confirmation','role_id','manager_id']) ?>"
                            data-bs-toggle="tab" data-bs-target="#tab-credentials" type="button">
                        <i class="bi bi-shield-lock"></i> Credentials &amp; Role
                    </button>
                </li>
            </ul>

            <div class="tab-content pt-4">
                <!-- BASIC DETAILS -->
                <div class="tab-pane fade show active" id="tab-basic">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Employee Code *</label>
                            <input type="text" name="employee_code" class="form-control" value="<?= $val('employee_code') ?>" required>
                            <?= $err('employee_code') ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" value="<?= $val('first_name') ?>" required>
                            <?= $err('first_name') ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" value="<?= $val('last_name') ?>" required>
                            <?= $err('last_name') ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <?php foreach (['', 'Male', 'Female', 'Other'] as $g): ?>
                                    <option value="<?= e($g) ?>" <?= ($form['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g === '' ? 'Select…' : e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" value="<?= $val('date_of_birth') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= $val('phone') ?>">
                            <?= $err('phone') ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="<?= $val('address') ?>">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-outline-primary next-tab" data-next="#tab-account">Next <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <!-- ACCOUNT DETAILS -->
                <div class="tab-pane fade" id="tab-account">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Department *</label>
                            <input type="text" name="department" class="form-control" value="<?= $val('department') ?>" required>
                            <?= $err('department') ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Designation *</label>
                            <input type="text" name="designation" class="form-control" value="<?= $val('designation') ?>" required>
                            <?= $err('designation') ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Employment Type</label>
                            <select name="employment_type" class="form-select">
                                <?php foreach (['Full-time', 'Part-time', 'Contract', 'Intern'] as $t): ?>
                                    <option value="<?= e($t) ?>" <?= ($form['employment_type'] ?? 'Full-time') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Joining *</label>
                            <input type="date" name="date_of_joining" class="form-control" value="<?= $val('date_of_joining') ?>" required>
                            <?= $err('date_of_joining') ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Base Salary (monthly)</label>
                            <input type="number" step="0.01" min="0" name="base_salary" class="form-control" value="<?= $val('base_salary', '0') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $k => $lbl): ?>
                                    <option value="<?= $k ?>" <?= ($form['status'] ?? 'active') === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <button type="button" class="btn btn-outline-secondary prev-tab" data-prev="#tab-basic"><i class="bi bi-arrow-left"></i> Back</button>
                        <button type="button" class="btn btn-outline-primary next-tab" data-next="#tab-credentials">Next <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <!-- CREDENTIALS & ROLE -->
                <div class="tab-pane fade" id="tab-credentials">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" value="<?= $val('username') ?>" required>
                            <?= $err('username') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= $val('email') ?>" required>
                            <?= $err('email') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password <?= $isEdit ? '<span class="text-muted small">(leave blank to keep current)</span>' : '*' ?></label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password"><i class="bi bi-eye"></i></button>
                            </div>
                            <div class="password-hints small text-muted mt-1"></div>
                            <?= $err('password') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                            <?= $err('password_confirmation') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role *</label>
                            <select name="role_id" class="form-select" required>
                                <option value="">Select role…</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= (int) $role['id'] ?>" <?= (int) ($form['role_id'] ?? 0) === (int) $role['id'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('role_id') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Assign Manager</label>
                            <select name="manager_id" class="form-select">
                                <option value="">No manager</option>
                                <?php foreach ($managers as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>" <?= (int) ($form['manager_id'] ?? 0) === (int) $m['id'] ? 'selected' : '' ?>>
                                        <?= e($m['first_name'] . ' ' . $m['last_name'] . ' — ' . $m['designation']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="must_change_password" id="mcp" value="1">
                                <label class="form-check-label" for="mcp">Require password change at next login</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <button type="button" class="btn btn-outline-secondary prev-tab" data-prev="#tab-account"><i class="bi bi-arrow-left"></i> Back</button>
                        <div>
                            <a href="<?= url('employees') ?>" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update Employee' : 'Create Employee' ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
