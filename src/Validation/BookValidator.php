<?php

declare(strict_types=1);

namespace App\Validation;

final class BookValidator
{
    public const TITLE_MAX = 255;
    public const AUTHOR_MAX = 255;
    public const ANNOTATION_MAX = 5000;
    public const YEAR_MIN = 1;

    private array $errors = [];
    private array $data = [];

    public function validate(array $input): bool
    {
        $this->errors = [];
        $this->data = [
            'title' => $this->requiredText($input, 'title', 'Název', self::TITLE_MAX),
            'author' => $this->requiredText($input, 'author', 'Autor', self::AUTHOR_MAX),
            'year' => $this->year($input),
            'annotation' => $this->optionalText($input, 'annotation', 'Anotace', self::ANNOTATION_MAX),
            'rating' => $this->rating($input),
        ];

        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function data(): array
    {
        return $this->data;
    }

    public static function yearMax(): int
    {
        return (int) date('Y');
    }

    private function requiredText(array $input, string $field, string $label, int $max): string
    {
        $value = $this->text($input, $field);

        if ($value === '') {
            $this->errors[$field] = "$label je povinný údaj.";
        } elseif (mb_strlen($value) > $max) {
            $this->errors[$field] = "$label může mít nejvýše $max znaků.";
        }

        return $value;
    }

    private function optionalText(array $input, string $field, string $label, int $max): ?string
    {
        $value = $this->text($input, $field);

        if (mb_strlen($value) > $max) {
            $this->errors[$field] = "$label může mít nejvýše $max znaků.";
        }

        return $value === '' ? null : $value;
    }

    private function year(array $input): ?int
    {
        $value = $this->text($input, 'year');
        $max = self::yearMax();

        if ($value === '') {
            $this->errors['year'] = 'Rok vydání je povinný údaj.';
            return null;
        }

        $year = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => self::YEAR_MIN, 'max_range' => $max],
        ]);

        if ($year === false) {
            $this->errors['year'] = 'Rok vydání musí být celé číslo od ' . self::YEAR_MIN . " do $max.";
            return null;
        }

        return $year;
    }

    private function rating(array $input): ?int
    {
        $value = $this->text($input, 'rating');

        if ($value === '') {
            return null;
        }

        $rating = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 5],
        ]);

        if ($rating === false) {
            $this->errors['rating'] = 'Hodnocení musí být celé číslo od 1 do 5.';
            return null;
        }

        return $rating;
    }

    private function text(array $input, string $field): string
    {
        $value = $input[$field] ?? '';

        return is_scalar($value) ? trim((string) $value) : '';
    }
}