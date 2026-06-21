<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <i class="bi bi-hexagon-fill"></i>
            <span><?= e(config('app_name')) ?></span>
        </div>
        <p class="auth-sub">Sign in to your workspace</p>

        <?php if ($msg = flash('error')): ?>
            <div class="alert alert-danger py-2"><?= e($msg) ?></div>
        <?php endif; ?>

        <form id="loginForm" method="post" action="<?= url('login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username or Email</label>
                <input type="text" name="login" class="form-control" value="<?= e(old('login')) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="loginPassword" class="form-control" required>
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#loginPassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </form>

        <div class="demo-creds">
            <div class="demo-title">Demo accounts</div>
            <div class="demo-grid">
                <button class="demo-pill" data-user="hr" data-pass="Hr@12345">HR</button>
                <button class="demo-pill" data-user="manager" data-pass="Manager@123">Manager</button>
                <button class="demo-pill" data-user="employee" data-pass="Employee@123">Employee</button>
            </div>
        </div>
    </div>
</div>
