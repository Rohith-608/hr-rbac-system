<div class="row g-3">
    <div class="col-lg-5">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-plus"></i> Apply for Leave</h5>
                <form id="leaveForm" method="post" action="<?= url('leave/apply') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Leave Type *</label>
                        <select name="leave_type" class="form-select" required>
                            <option value="">Select…</option>
                            <?php foreach (['Casual', 'Sick', 'Earned', 'Unpaid', 'Maternity', 'Paternity'] as $t): ?>
                                <option value="<?= e($t) ?>"><?= e($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Start Date *</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">End Date *</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-send"></i> Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock-history"></i> My Requests</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (!$leaves): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">No leave requests yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($leaves as $lv):
                            $variant = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$lv['status']] ?? 'secondary'; ?>
                            <tr>
                                <td><?= e($lv['leave_type']) ?></td>
                                <td><?= e(date('d M', strtotime($lv['start_date']))) ?></td>
                                <td><?= e(date('d M', strtotime($lv['end_date']))) ?></td>
                                <td class="text-truncate" style="max-width:160px"><?= e($lv['reason'] ?: '—') ?></td>
                                <td><span class="badge bg-<?= $variant ?>"><?= e(ucfirst($lv['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
