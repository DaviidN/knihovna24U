<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;
use Throwable;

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

        public function exists(string $title, string $author, int $year): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM books WHERE title = :title AND author = :author AND year = :year'
        );
        $stmt->execute(['title' => $title, 'author' => $author, 'year' => $year]);

        return $stmt->fetchColumn() !== false;
    }

    public function create(array $book): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (title, author, year, annotation, rating)
             VALUES (:title, :author, :year, :annotation, :rating)'
        );
        $stmt->execute([
            'title' => $book['title'],
            'author' => $book['author'],
            'year' => $book['year'],
            'annotation' => $book['annotation'],
            'rating' => $book['rating'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function transaction(callable $callback): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $result = $callback();
            $this->pdo->commit();

            return $result;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}