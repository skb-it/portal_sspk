<?php

declare(strict_types=1);

namespace App\Controllers;

abstract class AppController
{
    protected function render(string $template, array $variables = [], ?string $layout = 'app'): void
    {
        extract($variables, EXTR_SKIP);

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';
        $content = ob_get_clean();

        if ($layout !== null) {
            require dirname(__DIR__, 2) . '/public/views/layouts/' . $layout . '.html.php';
            return;
        }

        echo $content;
    }
}