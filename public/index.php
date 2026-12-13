<?php
declare(strict_types=1);

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST'),
    getenv('DB_PORT'),
    getenv('DB_NAME')
);

try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASSWORD'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $books = $pdo->query('SELECT title, author, year FROM books ORDER BY title')->fetchAll();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Chyba připojení k databázi: ' . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="cs">
<head><meta charset="UTF-8"><title>Knihovna – test</title></head>
<body>
<h1>Docker běží ✅ (<?= count($books) ?> knih v DB)</h1>
<ul>
<?php foreach ($books as $b): ?>
    <li><?= htmlspecialchars($b['title']) ?> – <?= htmlspecialchars($b['author']) ?> (<?= (int) $b['year'] ?>)</li>
<?php endforeach; ?>
</ul>
</body>
</html>
