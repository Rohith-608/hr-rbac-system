<div class="row g-3">
    <div class="col-lg-4">
        <div class="card panel text-center">
            <div class="card-body">
                <div class="clock-display" id="liveClock"><?= date('h:i:s A') ?></div>
                <div class="text-muted mb-3"><?= date('l, d M Y') ?></div>

                <?php $checkedIn = $today && $today['check_in_at']; $checkedOut = $today && $today['check_out_at']; ?>

                <?php if (!$checkedIn): ?>
                    <form method="post" action="<?= url('attendance/checkin') ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-success btn-lg w-100"><i class="bi bi-box-arrow-in-right"></i> Check In</button>
                    </form>
                <?php elseif (!$checkedOut): ?>
                    <div class="alert alert-info py-2">Checked in at <strong><?= date('h:i A', strtotime($today['check_in_at'])) ?></strong></div>
                    <form method="post" action="<?= url('attendance/checkout') ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-lg w-100"><i class="bi bi-box-arrow-right"></i> Check Out</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-success">
                        You're done for today!<br>
                        In: <strong><?= date('h:i A', strtotime($today['check_in_at'])) ?></strong> &middot;
                        Out: <strong><?= date('h:i A', strtotime($today['check_out_at'])) ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card panel">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-week"></i> Recent Attendance</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (!$history): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">No records yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($history as $row):
                            $hours = ($row['check_in_at'] && $row['check_out_at'])
                                ? round((strtotime($row['check_out_at']) - strtotime($row['check_in_at'])) / 3600, 1) : null; ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($row['work_date']))) ?></td>
                                <td><?= $row['check_in_at'] ? date('h:i A', strtotime($row['check_in_at'])) : '—' ?></td>
                                <td><?= $row['check_out_at'] ? date('h:i A', strtotime($row['check_out_at'])) : '—' ?></td>
                                <td><?= $hours !== null ? $hours . ' h' : '—' ?></td>
                                <td><span class="badge bg-success"><?= e(ucfirst($row['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
