<div class="row g-3">
    <div class="col-lg-8">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-shield-lock"></i> Role Permissions</h5>
                <p class="text-muted">As HR, you control exactly what each role can do. Toggle permissions and save — changes apply to everyone in that role immediately.</p>

                <ul class="nav nav-pills mb-3" role="tablist">
                    <?php foreach ($roles as $i => $role): ?>
                        <li class="nav-item">
                            <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#role-<?= (int) $role['id'] ?>" type="button">
                                <?= e($role['name']) ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="tab-content">
                    <?php foreach ($roles as $i => $role): $assigned = $matrix[$role['id']]; ?>
                        <div class="tab-pane fade <?= $i === 0 ? 'show active' : '' ?>" id="role-<?= (int) $role['id'] ?>">
                            <form method="post" action="<?= url('permissions/update') ?>" class="permission-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="role_id" value="<?= (int) $role['id'] ?>">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="text-muted small"><?= e($role['description'] ?: '—') ?></div>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary select-all">Select all</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary clear-all">Clear</button>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <?php foreach ($catalogue as $group => $perms): ?>
                                        <div class="col-md-6">
                                            <div class="perm-group">
                                                <div class="perm-group-title"><?= e($group) ?></div>
                                                <?php foreach ($perms as $key => $label): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="permissions[]" value="<?= e($key) ?>"
                                                               id="<?= e($key . '-' . $role['id']) ?>"
                                                               <?= in_array($key, $assigned, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="<?= e($key . '-' . $role['id']) ?>"><?= e($label) ?></label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="text-end mt-3">
                                    <button class="btn btn-primary"><i class="bi bi-save"></i> Save <?= e($role['name']) ?> Permissions</button>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-plus-circle"></i> New Role</h5>
                <form method="post" action="<?= url('permissions/role') ?>" novalidate id="roleForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Role Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-outline-primary w-100">Create Role</button>
                </form>
                <hr>
                <p class="small text-muted mb-0">After creating a role, assign its permissions from the tabs on the left, then add employees to it from the employee form.</p>
            </div>
        </div>
    </div>
</div>
