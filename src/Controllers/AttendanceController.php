<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class AttendanceController
{
    public function index(): void
    {
        require_permission('attendance.manage');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];
        $today = date('Y-m-d');

        $s = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?');
        $s->execute([$empId, $today]);
        $todayRecord = $s->fetch() ?: null;

        $h = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? ORDER BY work_date DESC LIMIT 15');
        $h->execute([$empId]);

        render('attendance', [
            'title'   => 'Attendance',
            'today'   => $todayRecord,
            'history' => $h->fetchAll(),
        ]);
    }

    public function checkIn(): void
    {
        require_permission('attendance.manage');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];
        $today = date('Y-m-d');
        $now   = date('Y-m-d H:i:s');

        $s = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?');
        $s->execute([$empId, $today]);
        if ($s->fetch()) {
            flash('info', 'You have already checked in today.');
        } else {
            $pdo->prepare('INSERT INTO attendance (employee_id, work_date, check_in_at, status) VALUES (?,?,?,?)')
                ->execute([$empId, $today, $now, 'present']);
            flash('success', 'Checked in at ' . date('h:i A') . '.');
        }
        redirect('attendance');
    }

    public function checkOut(): void
    {
        require_permission('attendance.manage');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];
        $today = date('Y-m-d');

        $s = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?');
        $s->execute([$empId, $today]);
        $rec = $s->fetch();

        if (!$rec) {
            flash('error', 'You need to check in first.');
        } elseif ($rec['check_out_at']) {
            flash('info', 'You have already checked out today.');
        } else {
            $pdo->prepare('UPDATE attendance SET check_out_at = ? WHERE id = ?')
                ->execute([date('Y-m-d H:i:s'), $rec['id']]);
            flash('success', 'Checked out at ' . date('h:i A') . '.');
        }
        redirect('attendance');
    }
}
