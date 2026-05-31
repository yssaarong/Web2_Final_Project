<?php

namespace Core\Http;

/**
 * Request class - wraps HTTP request data
 * Single Responsibility: Handle HTTP request input only
 */
readonly class Request
{
    public function __construct(
        private array $queryParams = [],
        private array $postParams = [],
        private array $serverData = [],
        private array $fileData = []
    ) {}

    public static function fromGlobals(): self
    {
        $postParams = self::readBodyParams($_POST, $_SERVER);

        return new self(
            queryParams: $_GET,
            postParams: $postParams,
            serverData: $_SERVER,
            fileData: $_FILES
        );
    }

    public function getMethod(): string
    {
        return strtoupper($this->serverData['REQUEST_METHOD'] ?? 'GET');
    }

    public function getPath(): string
    {
        $requestUri = $this->serverData['REQUEST_URI'] ?? '/';
        return parse_url($requestUri, PHP_URL_PATH);
    }

    public function getQuery(string $key, ?string $default = null): ?string
    {
        $value = $this->queryParams[$key] ?? $default;
        if ($value === null) {
            return $default;
        }

        return is_scalar($value) ? (string)$value : $default;
    }

    public function getPost(string $key, ?string $default = null): ?string
    {
        $value = $this->postParams[$key] ?? $default;
        if ($value === null) {
            return $default;
        }

        return is_scalar($value) ? (string)$value : $default;
    }

    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    public function getPostParams(): array
    {
        return $this->postParams;
    }

    public function getServerData(): array
    {
        return $this->serverData;
    }

    public function getFileData(): array
    {
        return $this->fileData;
    }

    public function isPost(): bool
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->getMethod() === 'GET';
    }

    private static function readBodyParams(array $postParams, array $serverData): array
    {
        $contentType = strtolower($serverData['CONTENT_TYPE'] ?? '');
        $body = file_get_contents('php://input') ?: '';

        if (str_contains($contentType, 'application/json')) {
            $json = json_decode($body, true);
            return is_array($json) ? array_merge($postParams, $json) : $postParams;
        }

        if (
            $body !== ''
            && str_contains($contentType, 'application/x-www-form-urlencoded')
        ) {
            parse_str($body, $bodyParams);
            return array_merge($postParams, $bodyParams);
        }

        return $postParams;
    }
}
