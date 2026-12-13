<?php

declare(strict_types=1);

use App\Database;
use App\Repository\BookRepository;
use App\View;

require_once __DIR__ . '/../src/bootstrap.php';

$repository = new BookRepository(Database::connection());
$view = new View(__DIR__ . '/../templates');

$view->render('books/index', [
    'title' => 'Seznam knih',
    'books' => $repository->findAll(),
]);