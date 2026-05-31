<?php

namespace Core\View;

/**
 * View Engine - basic template rendering
 * Single Responsibility: View rendering only
 */
class Engine
{
    private string $viewPath;
    private array $data = [];

    public function __construct(string $viewPath = 'app/Views')
    {
        $this->viewPath = $viewPath;
    }

    public function render(string $view, array $data = []): string
    {
        $this->data = $data;
        $filePath = $this->viewPath . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($filePath)) {
            throw new \Exception("View not found: {$view}");
        }

        ob_start();
        extract($this->data);
        $escape = fn($value) => $this->escape($value);
        include $filePath;
        return ob_get_clean();
    }

    public function escape(mixed $value): string
    {
        if (is_array($value) || is_object($value)) {
            return '';
        }
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
