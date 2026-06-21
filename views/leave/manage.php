<div class="card panel">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-check2-square"></i> Leave Requests</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                <?php if (!$leaves): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">No leave requests to review.</td></tr>
                <?php endif; ?>
                <?php foreach ($leaves as $lv):
                    $variant = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$lv['status']] ?? 'secondary'; ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($lv['first_name'] . ' ' . $lv['last_name']) ?></div>
                            <div class="small text-muted"><?= e($lv['employee_code']) ?></div>
                        </td>
                        <td><?= e($lv['leave_type']) ?></td>
                        <td><?= e(date('d M Y', strtotime($lv['start_date']))) ?></td>
                        <td><?= e(date('d M Y', strtotime($lv['end_date']))) ?></td>
                        <td class="text-truncate" style="max-width:180px"><?= e($lv['reason'] ?: '—') ?></td>
                        <td><span class="badge bg-<?= $variant ?>"><?= e(ucfirst($lv['status'])) ?></span></td>
                        <td class="text-end">
                            <?php if ($lv['status'] === 'pending'): ?>
                                <form method="post" action="<?= url('leave/review') ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $lv['id'] ?>">
                                    <button name="action" value="approve" class="btn btn-sm btn-success"><i class="bi bi-check"></i> Approve</button>
                                    <button name="action" value="reject" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i> Reject</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">Reviewed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
