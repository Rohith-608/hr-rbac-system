<?php use App\Auth; ?>

<div class="card panel">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form class="d-flex" method="get" action="<?= url() ?>">
                <input type="hidden" name="route" value="employees">
                <input type="search" name="q" class="form-control" placeholder="Search name, code, department…" value="<?= e($search) ?>">
                <button class="btn btn-outline-secondary ms-2"><i class="bi bi-search"></i></button>
            </form>
            <?php if (Auth::can('employee.create')): ?>
                <a href="<?= url('employees/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Employee</a>
            <?php endif; ?>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Code</th><th>Name</th><th>Department</th><th>Designation</th>
                        <th>Role</th><th>Manager</th><th>Status</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$employees): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No employees found.</td></tr>
                <?php endif; ?>
                <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark"><?= e($emp['employee_code']) ?></span></td>
                        <td>
                            <div class="fw-semibold"><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></div>
                            <div class="small text-muted"><?= e($emp['email']) ?></div>
                        </td>
                        <td><?= e($emp['department']) ?></td>
                        <td><?= e($emp['designation']) ?></td>
                        <td><span class="role-badge"><?= e($emp['role_name'] ?? '—') ?></span></td>
                        <td><?= e($emp['mgr_first'] ? $emp['mgr_first'] . ' ' . $emp['mgr_last'] : '—') ?></td>
                        <td>
                            <span class="badge bg-<?= $emp['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= e(ucfirst($emp['status'])) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?= url('employees/view', ['id' => $emp['id']]) ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <?php if (Auth::can('employee.edit')): ?>
                                <a href="<?= url('employees/edit', ['id' => $emp['id']]) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?php endif; ?>
                            <?php if (Auth::can('employee.delete')): ?>
                                <form method="post" action="<?= url('employees/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this employee?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $emp['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
