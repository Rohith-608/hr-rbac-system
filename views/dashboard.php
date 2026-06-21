<?php use App\Auth; $user = Auth::user(); ?>

<div class="welcome-banner mb-4">
    <div>
        <h2 class="mb-1">Hello, <?= e($user['username']) ?> 👋</h2>
        <p class="mb-0">You are signed in as <strong><?= e($user['role_name']) ?></strong>. Here's your overview.</p>
    </div>
    <a href="<?= url('account/password') ?>" class="btn btn-light btn-sm"><i class="bi bi-key"></i> Change password</a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [];
    if (isset($stats['employees']))     $cards[] = ['Employees', $stats['employees'], 'people', 'primary'];
    if (isset($stats['team_size']))     $cards[] = ['My Team', $stats['team_size'], 'diagram-3', 'info'];
    if (isset($stats['pending_leave'])) $cards[] = ['Pending Leave', $stats['pending_leave'], 'calendar-check', 'warning'];
    if (isset($stats['payruns']))       $cards[] = ['Pay Runs', $stats['payruns'], 'cash-stack', 'success'];
    foreach ($cards as [$label, $value, $icon, $variant]): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card stat-<?= $variant ?>">
                <div class="stat-icon"><i class="bi bi-<?= $icon ?>"></i></div>
                <div>
                    <div class="stat-value"><?= e((string) $value) ?></div>
                    <div class="stat-label"><?= e($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <?php if (Auth::can('attendance.manage')): ?>
    <div class="col-lg-6">
        <div class="card panel h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock"></i> Today's Attendance</h5>
                <?php if (!$attendance): ?>
                    <p class="text-muted">You haven't checked in yet today.</p>
                <?php else: ?>
                    <p class="mb-1">Check-in: <strong><?= $attendance['check_in_at'] ? date('h:i A', strtotime($attendance['check_in_at'])) : '—' ?></strong></p>
                    <p>Check-out: <strong><?= $attendance['check_out_at'] ? date('h:i A', strtotime($attendance['check_out_at'])) : '—' ?></strong></p>
                <?php endif; ?>
                <a href="<?= url('attendance') ?>" class="btn btn-sm btn-primary">Go to Attendance</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (Auth::can('payroll.view')): ?>
    <div class="col-lg-6">
        <div class="card panel h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cash-stack"></i> Latest Payslip</h5>
                <?php if (!$lastSlip): ?>
                    <p class="text-muted">No payslip generated yet.</p>
                <?php else: ?>
                    <p class="mb-1">Period: <strong><?= e($lastSlip['period']) ?></strong></p>
                    <p>Net pay: <strong>₹<?= number_format((float) $lastSlip['net_pay'], 2) ?></strong></p>
                    <a href="<?= url('payroll/slip', ['id' => $lastSlip['id']]) ?>" class="btn btn-sm btn-success">View Payslip</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-12">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (nav_items() as $item): if ($item['route'] === 'dashboard') continue; ?>
                        <a href="<?= url($item['route']) ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-<?= e($item['icon']) ?>"></i> <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
