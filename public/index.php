<?php

declare(strict_types=1);

use App\Controller\BookController;
use App\Database;
use App\Repository\BookRepository;
use App\Router;
use App\View;

require_once __DIR__ . '/../src/bootstrap.php';

$view  = new View(__DIR__ . '/../templates');
$books = new BookController(new BookRepository(Database::connection()), $view);

$router = new Router();
$router->get('/', [$books, 'index']);
$router->get('/book/{id}', [$books, 'show']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    fn () => $view->render('errors/404', ['title' => 'Stránka nenalezena'], 404)
);