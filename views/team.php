<div class="card panel">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-diagram-3"></i> My Team</h5>
        <p class="text-muted">Live status of your direct reports — attendance, weekly hours and a performance signal.</p>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Member</th><th>Today</th><th>This Week</th><th>Performance</th><th>Pending Leave</th></tr>
                </thead>
                <tbody>
                <?php if (!$team): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No team members assigned to you.</td></tr>
                <?php endif; ?>
                <?php foreach ($team as $m):
                    $present = $m['check_in_at'] ? true : false;
                    $perfVariant = $m['performance'] >= 75 ? 'success' : ($m['performance'] >= 40 ? 'warning' : 'danger'); ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar"><?= e(strtoupper(substr($m['first_name'], 0, 1))) ?></div>
                                <div>
                                    <div class="fw-semibold"><?= e($m['first_name'] . ' ' . $m['last_name']) ?></div>
                                    <div class="small text-muted"><?= e($m['designation']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($present): ?>
                                <span class="badge bg-success">In <?= date('h:i A', strtotime($m['check_in_at'])) ?></span>
                                <?php if ($m['check_out_at']): ?><span class="badge bg-secondary">Out</span><?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-light text-dark">Not in</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e((string) $m['week_hours']) ?> h</td>
                        <td style="min-width:160px">
                            <div class="progress" style="height:8px">
                                <div class="progress-bar bg-<?= $perfVariant ?>" style="width: <?= (int) $m['performance'] ?>%"></div>
                            </div>
                            <small class="text-muted"><?= (int) $m['performance'] ?>%</small>
                        </td>
                        <td><?php if ($m['pending_leaves'] > 0): ?><span class="badge bg-warning"><?= (int) $m['pending_leaves'] ?> pending</span><?php else: ?>—<?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
