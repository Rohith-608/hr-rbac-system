<?php

namespace App\Controllers;

use App\Auth;
use App\Database;

class AccountController
{
    public function passwordForm(): void
    {
        require_login();
        render('account/password', ['title' => 'Change Password', 'errors' => []]);
    }

    public function updatePassword(): void
    {
        require_login();
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';
        $user    = Auth::user();
        $errors  = [];

        $row = Database::pdo()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $row->execute([$user['id']]);
        $hash = $row->fetchColumn();

        if (!password_verify($current, $hash)) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }

        $pwErrors = Auth::validatePassword($new, config('password_policy'));
        if ($pwErrors) {
            $errors['password'] = $pwErrors[0];
        } elseif ($new !== $confirm) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        if ($errors) {
            render('account/password', ['title' => 'Change Password', 'errors' => $errors]);
            return;
        }

        Database::pdo()->prepare('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?')
            ->execute([Auth::hash($new), $user['id']]);

        flash('success', 'Password changed successfully.');
        redirect('dashboard');
    }
}
