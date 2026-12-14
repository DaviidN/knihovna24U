<?php

declare(strict_types=1);

namespace App\Controller;

use App\Auth;
use App\View;

final class AuthController
{
    public function __construct(
        private readonly Auth $auth,
        private readonly View $view,
    ) {
    }

    public function showLogin(): void
    {
        if ($this->auth->check()) {
            redirect('/admin');
        }

        $this->renderLogin();
    }

    public function login(): void
    {
        if (!csrf_valid()) {
            $this->renderLogin('Formulář vypršel, zkuste to prosím znovu.', status: 419);
            return;
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->renderLogin('Vyplňte uživatelské jméno i heslo.', $username, 422);
            return;
        }

        if (!$this->auth->attempt($username, $password)) {
            $this->renderLogin('Nesprávné uživatelské jméno nebo heslo.', $username, 422);
            return;
        }

        flash('Přihlášení proběhlo úspěšně.');
        redirect('/admin');
    }

    public function logout(): void
    {
        if (csrf_valid()) {
            $this->auth->logout();
            flash('Byli jste odhlášeni.');
        }

        redirect('/');
    }

    private function renderLogin(?string $error = null, string $username = '', int $status = 200): void
    {
        $this->view->render('admin/login', [
            'title' => 'Přihlášení',
            'error' => $error,
            'username' => $username,
        ], $status);
    }
}