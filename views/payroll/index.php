<div class="card panel">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-cash-stack"></i> My Payslips</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Period</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net Pay</th><th class="text-end">Payslip</th></tr></thead>
                <tbody>
                <?php if (!$payslips): ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">No payslips generated yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($payslips as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($p['period']) ?></td>
                        <td>₹<?= number_format((float) $p['basic'], 2) ?></td>
                        <td>₹<?= number_format((float) $p['allowances'], 2) ?></td>
                        <td class="text-danger">₹<?= number_format((float) $p['deductions'], 2) ?></td>
                        <td class="fw-semibold text-success">₹<?= number_format((float) $p['net_pay'], 2) ?></td>
                        <td class="text-end"><a href="<?= url('payroll/slip', ['id' => $p['id']]) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-text"></i> View</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
