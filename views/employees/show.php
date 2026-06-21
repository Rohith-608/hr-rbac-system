<?php use App\Auth; ?>

<div class="card panel">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar avatar-lg"><?= e(strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1))) ?></div>
                <div>
                    <h3 class="mb-0"><?= e($employee['first_name'] . ' ' . $employee['last_name']) ?></h3>
                    <div class="text-muted"><?= e($employee['designation']) ?> &middot; <?= e($employee['department']) ?></div>
                    <span class="role-badge mt-1 d-inline-block"><?= e($employee['role_name'] ?? '—') ?></span>
                </div>
            </div>
            <?php if (Auth::can('employee.edit')): ?>
                <a href="<?= url('employees/edit', ['id' => $employee['id']]) ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="section-heading">Basic Details</h6>
                <dl class="profile-list">
                    <dt>Employee Code</dt><dd><?= e($employee['employee_code']) ?></dd>
                    <dt>Gender</dt><dd><?= e($employee['gender'] ?: '—') ?></dd>
                    <dt>Date of Birth</dt><dd><?= e($employee['date_of_birth'] ?: '—') ?></dd>
                    <dt>Phone</dt><dd><?= e($employee['phone'] ?: '—') ?></dd>
                    <dt>Address</dt><dd><?= e($employee['address'] ?: '—') ?></dd>
                </dl>
            </div>
            <div class="col-md-6">
                <h6 class="section-heading">Employment</h6>
                <dl class="profile-list">
                    <dt>Department</dt><dd><?= e($employee['department']) ?></dd>
                    <dt>Designation</dt><dd><?= e($employee['designation']) ?></dd>
                    <dt>Joined</dt><dd><?= e($employee['date_of_joining'] ?: '—') ?></dd>
                    <dt>Type</dt><dd><?= e($employee['employment_type'] ?: '—') ?></dd>
                    <dt>Manager</dt><dd><?= e($employee['mgr_first'] ? $employee['mgr_first'] . ' ' . $employee['mgr_last'] : '—') ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
