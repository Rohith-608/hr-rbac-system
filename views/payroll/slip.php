<div class="card panel payslip">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="mb-0"><?= e(config('app_name')) ?></h4>
                <div class="text-muted">Payslip for <?= e($slip['period']) ?></div>
            </div>
            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div><strong><?= e($slip['first_name'] . ' ' . $slip['last_name']) ?></strong></div>
                <div class="text-muted"><?= e($slip['designation']) ?> · <?= e($slip['department']) ?></div>
                <div class="text-muted">Code: <?= e($slip['employee_code']) ?></div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="text-muted">Generated: <?= e(date('d M Y', strtotime($slip['generated_at']))) ?></div>
            </div>
        </div>

        <table class="table">
            <tbody>
                <tr><td>Basic Salary</td><td class="text-end">₹<?= number_format((float) $slip['basic'], 2) ?></td></tr>
                <tr><td>Allowances (20%)</td><td class="text-end text-success">+ ₹<?= number_format((float) $slip['allowances'], 2) ?></td></tr>
                <tr><td>Deductions (12%)</td><td class="text-end text-danger">- ₹<?= number_format((float) $slip['deductions'], 2) ?></td></tr>
                <tr class="table-active fw-bold"><td>Net Pay</td><td class="text-end">₹<?= number_format((float) $slip['net_pay'], 2) ?></td></tr>
            </tbody>
        </table>

        <a href="<?= url('payroll') ?>" class="btn btn-light btn-sm mt-2"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>
