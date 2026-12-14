<?php

declare(strict_types=1);

use App\Auth;
use App\Controller\AdminController;
use App\Controller\AuthController;
use App\Controller\BookController;
use App\Database;
use App\Repository\BookRepository;
use App\Repository\UserRepository;
use App\Router;
use App\View;
use App\Import\BookImporter;

require_once __DIR__ . '/../src/bootstrap.php';

$pdo = Database::connection();
$bookRepository = new BookRepository($pdo);
$auth = new Auth(new UserRepository($pdo));

$view = new View(__DIR__ . '/../templates');
$view->share('currentUser', $auth->user());

$books = new BookController($bookRepository, $view);
$authController = new AuthController($auth, $view);
$admin = new AdminController(
    $auth,
    $bookRepository,
    new BookImporter($bookRepository),
    $view,
    __DIR__ . '/../data/books.json',
);

$router = new Router();
$router->get('/', [$books, 'index']);
$router->get('/book/{id}', [$books, 'show']);
$router->get('/admin/login', [$authController, 'showLogin']);
$router->post('/admin/login', [$authController, 'login']);
$router->post('/admin/logout', [$authController, 'logout']);
$router->get('/admin', [$admin, 'index']);
$router->get('/admin/books/new', [$admin, 'createBook']);
$router->post('/admin/books', [$admin, 'storeBook']);
$router->get('/admin/import', [$admin, 'showImport']);
$router->post('/admin/import', [$admin, 'import']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    fn () => $view->render('errors/404', ['title' => 'Stránka nenalezena'], 404)
);