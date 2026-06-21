<?php $err = function (string $k) use ($errors) {
    return isset($errors[$k]) ? '<div class="field-error">' . e($errors[$k]) . '</div>' : '';
}; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-key"></i> Change Password</h5>
                <form id="passwordForm" method="post" action="<?= url('account/password') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Current Password *</label>
                        <input type="password" name="current_password" class="form-control" required>
                        <?= $err('current_password') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password *</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password"><i class="bi bi-eye"></i></button>
                        </div>
                        <div class="password-hints small text-muted mt-1"></div>
                        <?= $err('password') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        <?= $err('password_confirmation') ?>
                    </div>
                    <button class="btn btn-primary w-100">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
