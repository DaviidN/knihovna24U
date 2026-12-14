<?php

declare(strict_types=1);

namespace App\Controller;

use App\Auth;
use App\Import\BookImporter;
use App\Repository\BookRepository;
use App\Validation\BookValidator;
use App\View;
use InvalidArgumentException;

final class AdminController
{
    private const UPLOAD_MAX_BYTES = 1024 * 1024;

    public function __construct(
        private readonly Auth $auth,
        private readonly BookRepository $books,
        private readonly BookImporter $importer,
        private readonly View $view,
        private readonly string $importFile,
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

    public function createBook(): void
    {
        $this->requireLogin();

        $this->renderBookForm();
    }

    public function storeBook(): void
    {
        $this->requireLogin();

        if (!csrf_valid()) {
            $this->renderBookForm($_POST, ['form' => 'Formulář vypršel, odešlete ho prosím znovu.'], 419);
            return;
        }

        $validator = new BookValidator();

        if (!$validator->validate($_POST)) {
            $this->renderBookForm($_POST, $validator->errors(), 422);
            return;
        }

        $book = $validator->data();

        if ($this->books->exists($book['title'], $book['author'], $book['year'])) {
            $this->renderBookForm($_POST, ['form' => 'Kniha se stejným názvem, autorem a rokem vydání už v katalogu je.'], 422);
            return;
        }

        $id = $this->books->create($book);

        flash('Kniha „' . $book['title'] . '“ byla přidána.');
        redirect('/book/' . $id);
    }

    public function showImport(): void
    {
        $this->requireLogin();

        $report = $_SESSION['import_report'] ?? null;
        unset($_SESSION['import_report']);

        $this->renderImport(report: $report);
    }

    public function import(): void
    {
        $this->requireLogin();

        if (!csrf_valid()) {
            $this->renderImport('Formulář vypršel, odešlete ho prosím znovu.', status: 419);
            return;
        }

        try {
            [$json, $source] = ($_POST['source'] ?? '') === 'upload'
                ? [$this->readUploadedFile(), $_FILES['file']['name']]
                : [$this->readImportFile(), basename($this->importFile)];

            $result = $this->importer->importJson($json);
        } catch (InvalidArgumentException $e) {
            $this->renderImport($e->getMessage(), status: 422);
            return;
        }

        $_SESSION['import_report'] = $result->toArray() + ['source' => $source];

        flash(sprintf(
            'Import dokončen. Přidáno: %d, přeskočené duplicity: %d, chybné záznamy: %d.',
            $result->imported,
            $result->duplicates,
            count($result->invalid),
        ), $result->invalid === [] ? 'success' : 'info');

        redirect('/admin/import');
    }

    private function readImportFile(): string
    {
        if (!is_readable($this->importFile)) {
            throw new InvalidArgumentException('Připravený soubor ' . basename($this->importFile) . ' nebyl nalezen.');
        }

        return (string) file_get_contents($this->importFile);
    }

    private function readUploadedFile(): string
    {
        $file = $_FILES['file'] ?? null;

        if (!is_array($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException('Vyberte soubor k nahrání.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Soubor se nepodařilo nahrát, zkuste to prosím znovu.');
        }

        if ($file['size'] > self::UPLOAD_MAX_BYTES) {
            throw new InvalidArgumentException('Soubor je příliš velký, maximum je 1 MB.');
        }

        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'json') {
            throw new InvalidArgumentException('Nahrajte prosím soubor s příponou .json.');
        }

        return (string) file_get_contents($file['tmp_name']);
    }

    private function renderImport(?string $error = null, ?array $report = null, int $status = 200): void
    {
        $this->view->render('admin/import', [
            'title' => 'Import knih',
            'error' => $error,
            'report' => $report,
            'importFileName' => basename($this->importFile),
        ], $status);
    }

    private function renderBookForm(array $old = [], array $errors = [], int $status = 200): void
    {
        $this->view->render('admin/book-form', [
            'title' => 'Přidat knihu',
            'old' => $old,
            'errors' => $errors,
            'yearMax' => BookValidator::yearMax(),
        ], $status);
    }

    private function requireLogin(): void
    {
        if (!$this->auth->check()) {
            flash('Pro vstup do administrace se přihlaste.', 'info');
            redirect('/admin/login');
        }
    }
}