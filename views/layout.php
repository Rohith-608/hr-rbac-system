<?php
use App\Auth;
$user = Auth::user();
$current = $_GET['route'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard') ?> &middot; <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="<?= Auth::check() ? 'app-shell' : 'auth-shell' ?>">
<?php if (Auth::check()): ?>
    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-hexagon-fill"></i>
            <span><?= e(config('app_name')) ?></span>
        </div>
        <ul class="nav flex-column sidebar-nav">
            <?php foreach (nav_items() as $item): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current === $item['route'] ? 'active' : '' ?>" href="<?= url($item['route']) ?>">
                        <i class="bi bi-<?= e($item['icon']) ?>"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="sidebar-footer">
            <div class="user-chip">
                <div class="avatar"><?= e(strtoupper(substr($user['username'], 0, 1))) ?></div>
                <div>
                    <div class="fw-semibold"><?= e($user['username']) ?></div>
                    <div class="role-badge"><?= e($user['role_name']) ?></div>
                </div>
            </div>
            <a class="btn btn-sm btn-outline-light w-100 mt-2" href="<?= url('logout') ?>">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </nav>
    <main class="content">
        <header class="topbar">
            <h1 class="page-title"><?= e($title ?? 'Dashboard') ?></h1>
            <div class="topbar-meta"><i class="bi bi-calendar3"></i> <?= date('l, d M Y') ?></div>
        </header>
        <div class="container-fluid px-0">
            <?php foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $key => $variant): ?>
                <?php if ($msg = flash($key)): ?>
                    <div class="alert alert-<?= $variant ?> alert-dismissible fade show" role="alert">
                        <?= e($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
            <?= $content ?>
        </div>
    </main>
<?php else: ?>
    <?= $content ?>
<?php endif; ?>

<script src="<?= asset('vendor/jquery.min.js') ?>"></script>
<script src="<?= asset('vendor/jquery.validate.min.js') ?>"></script>
<script src="<?= asset('vendor/additional-methods.min.js') ?>"></script>
<script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
<script>
    window.APP = {
        passwordPolicy: <?= json_encode(config('password_policy')) ?>
    };
</script>
<script src="<?= asset('js/app.js') ?>"></script>
<?php unset($_SESSION['_old']); ?>
</body>
</html>
