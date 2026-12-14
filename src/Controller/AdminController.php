<?php

declare(strict_types=1);

namespace App\Controller;

use App\Auth;
use App\Repository\BookRepository;
use App\View;

final class AdminController
{
    public function __construct(
        private readonly Auth $auth,
        private readonly BookRepository $books,
        private readonly View $view,
    ) {
    }

    public function index(): void
    {
        $this->requireLogin();

        $this->view->render('admin/index', [
            'title' => 'Administrace',
            'bookCount' => count($this->books->findAll()),
        ]);
    }

    private function requireLogin(): void
    {
        if (!$this->auth->check()) {
            flash('Pro vstup do administrace se přihlaste.', 'info');
            redirect('/admin/login');
        }
    }
}