<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class TeamController
{
    public function index(): void
    {
        require_permission('team.view');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];
        $today = date('Y-m-d');

        $stmt = $pdo->prepare(
            "SELECT e.*, u.username,
                    a.check_in_at, a.check_out_at, a.status AS att_status,
                    (SELECT COALESCE(SUM(t.hours),0) FROM timesheets t
                       WHERE t.employee_id = e.id AND t.work_date >= date('now','-7 day')) AS week_hours,
                    (SELECT COUNT(*) FROM leaves l
                       WHERE l.employee_id = e.id AND l.status='pending') AS pending_leaves
             FROM employees e
             LEFT JOIN users u ON u.employee_id = e.id
             LEFT JOIN attendance a ON a.employee_id = e.id AND a.work_date = ?
             WHERE e.manager_id = ?
             ORDER BY e.first_name"
        );
        $stmt->execute([$today, $empId]);
        $team = $stmt->fetchAll();

        // Simple performance heuristic from timesheet hours (out of a 40h target).
        foreach ($team as &$member) {
            $member['performance'] = min(100, (int) round(($member['week_hours'] / 40) * 100));
        }
        unset($member);

        render('team', [
            'title' => 'My Team',
            'team'  => $team,
        ]);
    }
}
