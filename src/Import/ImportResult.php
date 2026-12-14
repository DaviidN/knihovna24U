<?php

declare(strict_types=1);

namespace App\Import;

final class ImportResult
{
    public int $imported = 0;
    public int $duplicates = 0;
    public array $invalid = [];

    public function addInvalid(int $row, string $title, array $errors): void
    {
        $this->invalid[] = ['row' => $row, 'title' => $title, 'errors' => $errors];
    }

    public function toArray(): array
    {
        return [
            'imported' => $this->imported,
            'duplicates' => $this->duplicates,
            'invalid' => $this->invalid,
        ];
    }
}