<?php
declare(strict_types=1);

use App\Database;

require __DIR__ . '/../src/bootstrap.php';

$books = Database::connection()
        ->query('SELECT title, author, year FROM books ORDER BY title')
        ->fetchAll();

?>
<!DOCTYPE html>
<html lang="cs">
<head><meta charset="UTF-8"><title>Knihovna – test</title></head>
<body>
<h1>Knihovna</h1>
<ul>
<?php foreach ($books as $b): ?>
    <li><?= htmlspecialchars($b['title']) ?> – <?= htmlspecialchars($b['author']) ?> (<?= (int) $b['year'] ?>)</li>
<?php endforeach; ?>
</ul>
</body>
</html>
