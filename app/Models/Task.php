<?php

namespace App\Models;

use Core\Database\Model;

class Task extends Model
{
    protected static string $table = 'tasks';

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_COMPLETED,
    ];

    public static function clean(array $data): array
    {
        return [
            'title' => self::text($data, 'title'),
            'description' => self::text($data, 'description'),
            'status' => self::text($data, 'status', self::STATUS_PENDING),
        ];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if ($data['title'] === '') {
            $errors['title'] = 'Title is required.';
        }

        if (strlen($data['title']) > 255) {
            $errors['title'] = 'Title must not be more than 255 characters.';
        }

        if (!in_array($data['status'], self::STATUSES, true)) {
            $errors['status'] = 'Status must be pending or completed.';
        }

        return $errors;
    }

    private static function text(array $data, string $key, string $default = ''): string
    {
        $value = $data[$key] ?? $default;

        if (!is_scalar($value)) {
            return $default;
        }

        return trim((string)$value);
    }
}
