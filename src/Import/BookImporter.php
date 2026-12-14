<?php

declare(strict_types=1);

namespace App\Import;

use App\Repository\BookRepository;
use App\Validation\BookValidator;
use InvalidArgumentException;
use JsonException;

final class BookImporter
{
    public function __construct(private readonly BookRepository $books)
    {
    }

    public function importJson(string $json): ImportResult
    {
        try {
            $records = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new InvalidArgumentException('Soubor neobsahuje platný JSON.');
        }

        if (!is_array($records) || !array_is_list($records)) {
            throw new InvalidArgumentException('JSON musí obsahovat pole knih, například [{"title": "…", …}].');
        }

        if ($records === []) {
            throw new InvalidArgumentException('Soubor neobsahuje žádné knihy.');
        }

        return $this->books->transaction(fn () => $this->importRecords($records));
    }

    private function importRecords(array $records): ImportResult
    {
        $result = new ImportResult();
        $validator = new BookValidator();

        foreach ($records as $index => $record) {
            $row = $index + 1;

            if (!is_array($record)) {
                $result->addInvalid($row, '', ['Záznam není objekt s údaji o knize.']);
                continue;
            }

            if (!$validator->validate($record)) {
                $title = is_scalar($record['title'] ?? null) ? (string) $record['title'] : '';
                $result->addInvalid($row, $title, array_values($validator->errors()));
                continue;
            }

            $book = $validator->data();

            if ($this->books->exists($book['title'], $book['author'], $book['year'])) {
                $result->duplicates++;
                continue;
            }

            $this->books->create($book);
            $result->imported++;
        }

        return $result;
    }
}