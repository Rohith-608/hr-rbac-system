<?php

namespace App\Controllers;

use App\Auth;

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }
        render('login', ['title' => 'Sign in']);
    }

    public function login(): void
    {
        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            flash('error', 'Please enter both username and password.');
            $_SESSION['_old']['login'] = $login;
            redirect('login');
        }

        if (Auth::attempt($login, $password)) {
            flash('success', 'Welcome back!');
            redirect('dashboard');
        }

        flash('error', 'Invalid credentials. Please try again.');
        $_SESSION['_old']['login'] = $login;
        redirect('login');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('login');
    }
}
