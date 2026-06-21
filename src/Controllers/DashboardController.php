<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class DashboardController
{
    public function index(): void
    {
        require_login();
        $pdo  = Database::pdo();
        $user = Auth::user();
        $empId = $user['employee_id'];

        $stats = [];
        $today = date('Y-m-d');

        if (Auth::can('employee.view')) {
            $stats['employees'] = (int) $pdo->query("SELECT COUNT(*) FROM employees WHERE status='active'")->fetchColumn();
        }
        if (Auth::can('leave.approve')) {
            if (Auth::can('permission.manage')) {
                $stats['pending_leave'] = (int) $pdo->query("SELECT COUNT(*) FROM leaves WHERE status='pending'")->fetchColumn();
            } else {
                $s = $pdo->prepare("SELECT COUNT(*) FROM leaves l JOIN employees e ON e.id=l.employee_id WHERE l.status='pending' AND e.manager_id = ?");
                $s->execute([$empId]);
                $stats['pending_leave'] = (int) $s->fetchColumn();
            }
        }
        if (Auth::can('team.view') && $empId) {
            $s = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE manager_id = ?");
            $s->execute([$empId]);
            $stats['team_size'] = (int) $s->fetchColumn();
        }
        if (Auth::can('payroll.generate')) {
            $stats['payruns'] = (int) $pdo->query("SELECT COUNT(DISTINCT period) FROM payroll")->fetchColumn();
        }

        // Self attendance state for the quick widget.
        $attendance = null;
        if ($empId && Auth::can('attendance.manage')) {
            $s = $pdo->prepare('SELECT * FROM attendance WHERE employee_id = ? AND work_date = ?');
            $s->execute([$empId, $today]);
            $attendance = $s->fetch() ?: null;
        }

        // Personal payslip preview.
        $lastSlip = null;
        if ($empId && Auth::can('payroll.view')) {
            $s = $pdo->prepare('SELECT * FROM payroll WHERE employee_id = ? ORDER BY period DESC LIMIT 1');
            $s->execute([$empId]);
            $lastSlip = $s->fetch() ?: null;
        }

        render('dashboard', [
            'title'      => 'Dashboard',
            'stats'      => $stats,
            'attendance' => $attendance,
            'lastSlip'   => $lastSlip,
        ]);
    }
}
