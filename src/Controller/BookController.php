<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BookRepository;
use App\View;

final class BookController
{
    public function __construct(
        private readonly BookRepository $books,
        private readonly View $view,
    ) {
    }

    public function index(): void
    {
        $this->view->render('books/index', [
            'title' => 'Seznam knih',
            'books' => $this->books->findAll(),
        ]);
    }

    public function show(int $id): void
    {
        $book = $this->books->find($id);

        if ($book === null) {
            $this->view->render('errors/404', ['title' => 'Kniha nenalezena'], 404);
            return;
        }

        $this->view->render('books/show', [
            'title' => $book['title'],
            'book'  => $book,
        ]);
    }
}