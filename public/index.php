<?php
/**
 * Front controller / router for PeopleHub HR.
 */

require __DIR__ . '/../src/bootstrap.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\EmployeeController;
use App\Controllers\AttendanceController;
use App\Controllers\LeaveController;
use App\Controllers\TimesheetController;
use App\Controllers\PayrollController;
use App\Controllers\TeamController;
use App\Controllers\PermissionController;
use App\Controllers\AccountController;

$route  = $_GET['route'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'];
$key    = $method . ' ' . $route;

// POST requests (except login) require a valid CSRF token.
if ($method === 'POST') {
    verify_csrf();
}

$routes = [
    'GET login'   => [AuthController::class, 'showLogin'],
    'POST login'  => [AuthController::class, 'login'],
    'GET logout'  => [AuthController::class, 'logout'],

    'GET dashboard' => [DashboardController::class, 'index'],

    'GET employees'          => [EmployeeController::class, 'index'],
    'GET employees/create'   => [EmployeeController::class, 'create'],
    'POST employees/store'   => [EmployeeController::class, 'store'],
    'GET employees/edit'     => [EmployeeController::class, 'edit'],
    'POST employees/update'  => [EmployeeController::class, 'update'],
    'POST employees/delete'  => [EmployeeController::class, 'delete'],
    'GET employees/view'     => [EmployeeController::class, 'show'],

    'GET attendance'          => [AttendanceController::class, 'index'],
    'POST attendance/checkin' => [AttendanceController::class, 'checkIn'],
    'POST attendance/checkout'=> [AttendanceController::class, 'checkOut'],

    'GET leave'          => [LeaveController::class, 'index'],
    'POST leave/apply'   => [LeaveController::class, 'apply'],
    'GET leave/manage'   => [LeaveController::class, 'manage'],
    'POST leave/review'  => [LeaveController::class, 'review'],

    'GET timesheet'        => [TimesheetController::class, 'index'],
    'POST timesheet/store' => [TimesheetController::class, 'store'],

    'GET payroll'           => [PayrollController::class, 'index'],
    'GET payroll/generate'  => [PayrollController::class, 'generateForm'],
    'POST payroll/generate' => [PayrollController::class, 'generate'],
    'GET payroll/slip'      => [PayrollController::class, 'slip'],

    'GET team' => [TeamController::class, 'index'],

    'GET permissions'         => [PermissionController::class, 'index'],
    'POST permissions/update' => [PermissionController::class, 'update'],
    'POST permissions/role'   => [PermissionController::class, 'createRole'],

    'GET account/password'  => [AccountController::class, 'passwordForm'],
    'POST account/password' => [AccountController::class, 'updatePassword'],
];

if (isset($routes[$key])) {
    [$class, $action] = $routes[$key];
    (new $class())->$action();
    exit;
}

// Unknown route.
http_response_code(404);
if (App\Auth::check()) {
    render('errors/404', ['title' => 'Not found']);
} else {
    redirect('login');
}
