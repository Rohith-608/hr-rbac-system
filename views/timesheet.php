<div class="row g-3">
    <div class="col-lg-5">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-journal-plus"></i> Log Hours</h5>
                <div class="alert alert-light border">This week: <strong><?= e((string) $weekHours) ?> h</strong> logged.</div>
                <form id="timesheetForm" method="post" action="<?= url('timesheet/store') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" name="work_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Project *</label>
                        <input type="text" name="project" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Task</label>
                        <input type="text" name="task" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hours *</label>
                        <input type="number" step="0.5" min="0.5" max="24" name="hours" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Add Entry</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-list-task"></i> Recent Entries</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Date</th><th>Project</th><th>Task</th><th>Hours</th></tr></thead>
                        <tbody>
                        <?php if (!$entries): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No timesheet entries yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($entries as $t): ?>
                            <tr>
                                <td><?= e(date('d M', strtotime($t['work_date']))) ?></td>
                                <td><?= e($t['project']) ?></td>
                                <td><?= e($t['task'] ?: '—') ?></td>
                                <td><span class="badge bg-primary"><?= e((string) $t['hours']) ?> h</span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
