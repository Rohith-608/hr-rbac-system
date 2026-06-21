<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class PayrollController
{
    public function index(): void
    {
        require_permission('payroll.view');
        $pdo   = Database::pdo();
        $empId = Auth::user()['employee_id'];

        $s = $pdo->prepare('SELECT * FROM payroll WHERE employee_id = ? ORDER BY period DESC');
        $s->execute([$empId]);

        render('payroll/index', [
            'title'    => 'My Payslips',
            'payslips' => $s->fetchAll(),
        ]);
    }

    public function slip(): void
    {
        require_permission('payroll.view');
        $pdo   = Database::pdo();
        $id    = (int) ($_GET['id'] ?? 0);
        $user  = Auth::user();

        $s = $pdo->prepare(
            'SELECT p.*, e.first_name, e.last_name, e.employee_code, e.designation, e.department
             FROM payroll p JOIN employees e ON e.id = p.employee_id WHERE p.id = ?'
        );
        $s->execute([$id]);
        $slip = $s->fetch();

        if (!$slip || (!Auth::can('payroll.generate') && $slip['employee_id'] != $user['employee_id'])) {
            flash('error', 'Payslip not found.');
            redirect('payroll');
        }

        render('payroll/slip', ['title' => 'Payslip', 'slip' => $slip]);
    }

    public function generateForm(): void
    {
        require_permission('payroll.generate');
        $pdo = Database::pdo();
        $period = $_GET['period'] ?? date('Y-m');

        $stmt = $pdo->prepare(
            "SELECT e.*, p.id AS payroll_id, p.net_pay
             FROM employees e
             LEFT JOIN payroll p ON p.employee_id = e.id AND p.period = ?
             WHERE e.status = 'active'
             ORDER BY e.first_name"
        );
        $stmt->execute([$period]);

        render('payroll/generate', [
            'title'     => 'Run Payroll',
            'period'    => $period,
            'employees' => $stmt->fetchAll(),
        ]);
    }

    public function generate(): void
    {
        require_permission('payroll.generate');
        $pdo    = Database::pdo();
        $period = trim($_POST['period'] ?? date('Y-m'));

        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            flash('error', 'Invalid payroll period.');
            redirect('payroll/generate');
        }

        $employees = $pdo->query("SELECT * FROM employees WHERE status='active'")->fetchAll();
        $count = 0;
        $upsert = $pdo->prepare(
            'INSERT INTO payroll (employee_id, period, basic, allowances, deductions, net_pay, generated_by)
             VALUES (?,?,?,?,?,?,?)
             ON CONFLICT(employee_id, period) DO UPDATE SET
                basic=excluded.basic, allowances=excluded.allowances,
                deductions=excluded.deductions, net_pay=excluded.net_pay,
                generated_by=excluded.generated_by, generated_at=datetime("now")'
        );

        foreach ($employees as $e) {
            $basic      = (float) $e['base_salary'];
            $allowances = round($basic * 0.20, 2);   // 20% allowances
            $deductions = round($basic * 0.12, 2);   // 12% PF/tax
            $net        = round($basic + $allowances - $deductions, 2);
            $upsert->execute([$e['id'], $period, $basic, $allowances, $deductions, $net, Auth::user()['id']]);
            $count++;
        }

        flash('success', "Payroll generated for $count employees ($period).");
        redirect('payroll/generate', ['period' => $period]);
    }
}
