<?php

namespace Core\Database;

/**
 * Base Model class - provides ORM-like functionality
 * Interface Segregation: Models implement only needed interfaces
 */
abstract class Model
{
    protected static string $table = '';
    protected static ?Connection $connection = null;
    protected array $attributes = [];
    protected array $original = [];

    public static function setConnection(Connection $connection): void
    {
        static::$connection = $connection;
    }

    protected static function getConnection(): Connection
    {
        if (static::$connection === null) {
            throw new \Exception('Database connection not set');
        }
        return static::$connection;
    }

    protected static function query(): QueryBuilder
    {
        return new QueryBuilder(static::getConnection());
    }

    public static function all(): array
    {
        $results = static::query()->table(static::$table)->get();
        return array_map(fn($data) => new static($data), $results);
    }

    public static function find(mixed $id): ?static
    {
        $result = static::query()
            ->table(static::$table)
            ->where('id', '=', $id)
            ->first();

        return $result ? new static($result) : null;
    }

    public static function where(string $column, string $operator, mixed $value): QueryBuilder
    {
        return static::query()->table(static::$table)->where($column, $operator, $value);
    }

    public static function create(array $attributes): ?static
    {
        $model = new static($attributes);
        return $model->save() ? $model : null;
    }

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
        $this->original = $attributes;
    }

    public function __get(string $name): mixed
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function save(): bool
    {
        if (isset($this->attributes['id'])) {
            $id = $this->attributes['id'];
            $data = $this->attributes;
            unset($data['id']);
            static::query()
                ->table(static::$table)
                ->where('id', '=', $id)
                ->update($data);

            return true;
        }

        if (!static::query()->table(static::$table)->insert($this->attributes)) {
            return false;
        }

        $id = static::getConnection()->lastInsertId();
        if ($id !== '' && $id !== '0') {
            $this->attributes['id'] = (int)$id;
        }

        return true;
    }

    public function delete(): bool
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }

        return (bool)static::query()
            ->table(static::$table)
            ->where('id', '=', $this->attributes['id'])
            ->delete();
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}
