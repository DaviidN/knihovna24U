<?php
declare(strict_types=1);

use App\Database;
use App\Repository\BookRepository;

require __DIR__ . '/../src/bootstrap.php';

$bookRepository = new BookRepository(Database::connection());
$books = $bookRepository->findAll();
$detail = $bookRepository->find(2);

?>
<!DOCTYPE html>
<html lang="cs">
<head><meta charset="UTF-8"><title>Knihovna</title></head>
<body>
<h1>Knihovna</h1>
<ul>
<?php foreach ($books as $b): ?>
    <li><?= htmlspecialchars($b['title']) ?> – <?= htmlspecialchars($b['author']) ?> (<?= (int) $b['year'] ?>)</li>
<?php endforeach; ?>
</ul>

<h2>Detaily Knihy</h2>
<p>Název: <?= $detail ? e($detail['title']) : 'nenalezeno' ?></p>
<p>Autor: <?= $detail ? e($detail['author']) : 'nenalezeno' ?></p>
<p>Rok vydání: <?= $detail ? (int) $detail['year'] : 'nenalezeno' ?></p>
<p>Popis: <?= $detail ? e($detail['annotation']) : 'nenalezeno' ?></p>
<p>Hodnocení: <?= $detail['rating'] !== null ? (int) $detail['rating'] : 'není k dispozici' ?></p>
</body>
</body>
</html>
