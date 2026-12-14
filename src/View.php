<?php

declare(strict_types=1);

namespace App;

final class View
{
    private array $shared = [];

    public function __construct(private readonly string $templateDir)
    {
    }

    public function share(string $key, mixed $value): void
    {
        $this->shared[$key] = $value;
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);

        $data += $this->shared;
        $content = $this->capture($template, $data);
        echo $this->capture('layout', $data + ['content' => $content]);
    }

    private function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $this->templateDir . '/' . $template . '.php';
        return (string) ob_get_clean();
    }
}