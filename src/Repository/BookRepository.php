<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class BookRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        return $this->pdo
            ->query('SELECT id, title, author, year, rating FROM books ORDER BY title')
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, author, year, annotation, rating FROM books WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }
}