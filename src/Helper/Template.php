<?php
declare(strict_types=1);

namespace AskonaLesson\Helper;

use RuntimeException;

final class Template
{
    public function __construct(
        private readonly string $templatesDir,
    ) {}

    public function render(string $template, array $arParams = []): string
    {
        $path = $this->templatesDir . '/' . $template . '/template.php';

        if (!is_file($path)) {
            throw new RuntimeException("Template not found: {$path}");
        }

        ob_start();
        require $path;

        return (string)ob_get_clean();
    }
}
