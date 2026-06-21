<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class TimesheetController
{
    public function index(): void
    {
        require_permission('timesheet.entry');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];

        $s = $pdo->prepare('SELECT * FROM timesheets WHERE employee_id = ? ORDER BY work_date DESC, id DESC LIMIT 30');
        $s->execute([$empId]);

        $week = $pdo->prepare(
            "SELECT COALESCE(SUM(hours),0) FROM timesheets WHERE employee_id = ? AND work_date >= date('now','-7 day')"
        );
        $week->execute([$empId]);

        render('timesheet', [
            'title'   => 'Timesheet',
            'entries' => $s->fetchAll(),
            'weekHours' => (float) $week->fetchColumn(),
        ]);
    }

    public function store(): void
    {
        require_permission('timesheet.entry');
        $empId = Auth::user()['employee_id'];

        $date    = trim($_POST['work_date'] ?? '');
        $project = trim($_POST['project'] ?? '');
        $task    = trim($_POST['task'] ?? '');
        $hours   = (float) ($_POST['hours'] ?? 0);
        $notes   = trim($_POST['notes'] ?? '');

        if (!$date || !$project || $hours <= 0) {
            flash('error', 'Date, project and a positive hours value are required.');
            redirect('timesheet');
        }
        if ($hours > 24) {
            flash('error', 'Hours cannot exceed 24 in a day.');
            redirect('timesheet');
        }

        Database::pdo()->prepare(
            'INSERT INTO timesheets (employee_id, work_date, project, task, hours, notes) VALUES (?,?,?,?,?,?)'
        )->execute([$empId, $date, $project, $task, $hours, $notes]);

        flash('success', 'Timesheet entry logged.');
        redirect('timesheet');
    }
}
