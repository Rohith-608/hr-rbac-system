<?php

namespace App\Controllers;

use App\Auth;
use App\Database;
use App\Rbac;

class PermissionController
{
    public function index(): void
    {
        require_permission('permission.manage');
        $pdo   = Database::pdo();
        $roles = $pdo->query('SELECT * FROM roles ORDER BY id')->fetchAll();

        $matrix = [];
        foreach ($roles as $role) {
            $matrix[$role['id']] = Rbac::permissionsForRole((int) $role['id']);
        }

        render('permissions', [
            'title'     => 'Roles & Permissions',
            'roles'     => $roles,
            'catalogue' => Rbac::CATALOGUE,
            'matrix'    => $matrix,
        ]);
    }

    public function update(): void
    {
        require_permission('permission.manage');
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $perms  = $_POST['permissions'] ?? [];

        if (!$roleId) {
            flash('error', 'Select a role to update.');
            redirect('permissions');
        }

        // Guard: HR role must keep the ability to manage permissions, else lock-out.
        $slug = Database::pdo()->query('SELECT slug FROM roles WHERE id = ' . $roleId)->fetchColumn();
        if ($slug === 'hr' && !in_array('permission.manage', $perms, true)) {
            $perms[] = 'permission.manage';
            flash('info', 'HR must retain permission management — it was kept enabled.');
        }

        Rbac::setRolePermissions($roleId, $perms);

        // Refresh the live session if the current user's role changed.
        Auth::refreshPermissions();

        flash('success', 'Permissions updated for the selected role.');
        redirect('permissions');
    }

    public function createRole(): void
    {
        require_permission('permission.manage');
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            flash('error', 'Role name is required.');
            redirect('permissions');
        }
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($name));

        try {
            Database::pdo()->prepare('INSERT INTO roles (name, slug, description, is_system) VALUES (?,?,?,0)')
                ->execute([$name, $slug, trim($_POST['description'] ?? '')]);
            flash('success', "Role \"$name\" created. Assign permissions below.");
        } catch (\PDOException $e) {
            flash('error', 'A role with that name already exists.');
        }
        redirect('permissions');
    }
}
