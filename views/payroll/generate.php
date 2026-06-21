<div class="card panel mb-3">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-calculator"></i> Run Payroll</h5>
        <p class="text-muted">Generates payslips for all active employees for the selected period. Allowances = 20% of base, deductions = 12% of base.</p>
        <form method="post" action="<?= url('payroll/generate') ?>" class="row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-auto">
                <label class="form-label">Period (YYYY-MM)</label>
                <input type="month" name="period" class="form-control" value="<?= e($period) ?>" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary"><i class="bi bi-play-fill"></i> Generate Payroll</button>
            </div>
        </form>
    </div>
</div>

<div class="card panel">
    <div class="card-body">
        <h6 class="section-heading">Status for <?= e($period) ?></h6>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Employee</th><th>Department</th><th>Base Salary</th><th>Status</th><th class="text-end">Payslip</th></tr></thead>
                <tbody>
                <?php foreach ($employees as $e): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($e['first_name'] . ' ' . $e['last_name']) ?></td>
                        <td><?= e($e['department']) ?></td>
                        <td>₹<?= number_format((float) $e['base_salary'], 2) ?></td>
                        <td>
                            <?php if ($e['payroll_id']): ?>
                                <span class="badge bg-success">Generated · ₹<?= number_format((float) $e['net_pay'], 2) ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($e['payroll_id']): ?>
                                <a href="<?= url('payroll/slip', ['id' => $e['payroll_id']]) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-text"></i></a>
                            <?php else: ?> — <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
