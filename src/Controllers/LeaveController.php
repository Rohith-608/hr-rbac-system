<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class LeaveController
{
    public function index(): void
    {
        require_permission('leave.apply');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];

        $s = $pdo->prepare('SELECT * FROM leaves WHERE employee_id = ? ORDER BY created_at DESC');
        $s->execute([$empId]);

        render('leave/index', [
            'title'  => 'My Leave',
            'leaves' => $s->fetchAll(),
        ]);
    }

    public function apply(): void
    {
        require_permission('leave.apply');
        $empId = Auth::user()['employee_id'];

        $type   = trim($_POST['leave_type'] ?? '');
        $start  = trim($_POST['start_date'] ?? '');
        $end    = trim($_POST['end_date'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        if (!$type || !$start || !$end) {
            flash('error', 'Leave type and dates are required.');
            redirect('leave');
        }
        if ($end < $start) {
            flash('error', 'End date cannot be before start date.');
            redirect('leave');
        }

        Database::pdo()->prepare(
            'INSERT INTO leaves (employee_id, leave_type, start_date, end_date, reason, status) VALUES (?,?,?,?,?,?)'
        )->execute([$empId, $type, $start, $end, $reason, 'pending']);

        flash('success', 'Leave request submitted for approval.');
        redirect('leave');
    }

    public function manage(): void
    {
        require_permission('leave.approve');
        $pdo   = Database::pdo();
        $user  = Auth::user();

        // HR sees all; a manager sees only their direct reports.
        if (Auth::can('permission.manage')) {
            $stmt = $pdo->query(
                "SELECT l.*, e.first_name, e.last_name, e.employee_code
                 FROM leaves l JOIN employees e ON e.id = l.employee_id
                 ORDER BY CASE l.status WHEN 'pending' THEN 0 ELSE 1 END, l.created_at DESC"
            );
        } else {
            $stmt = $pdo->prepare(
                "SELECT l.*, e.first_name, e.last_name, e.employee_code
                 FROM leaves l JOIN employees e ON e.id = l.employee_id
                 WHERE e.manager_id = ?
                 ORDER BY CASE l.status WHEN 'pending' THEN 0 ELSE 1 END, l.created_at DESC"
            );
            $stmt->execute([$user['employee_id']]);
        }

        render('leave/manage', [
            'title'  => 'Approve Leave',
            'leaves' => $stmt->fetchAll(),
        ]);
    }

    public function review(): void
    {
        require_permission('leave.approve');
        $id     = (int) ($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';
        $status = $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : null);

        if (!$status) {
            flash('error', 'Invalid action.');
            redirect('leave/manage');
        }

        Database::pdo()->prepare(
            'UPDATE leaves SET status = ?, reviewed_by = ?, reviewed_at = datetime("now") WHERE id = ?'
        )->execute([$status, Auth::user()['id'], $id]);

        flash('success', "Leave request {$status}.");
        redirect('leave/manage');
    }
}
