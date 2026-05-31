<?php

namespace Core\Database;

use PDO;

/**
 * Database Connection - manages PDO connection
 * Open/Closed principle: Can be extended with different drivers
 */
class Connection
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public static function make(array $config): self
    {
        $driver = $config['driver'] ?? 'sqlite';

        $dsn = match ($driver) {
            'mysql' => self::buildMySQLDSN($config),
            'sqlite' => "sqlite:{$config['database']}",
            default => throw new \Exception("Unsupported driver: {$driver}")
        };

        $pdo = new PDO($dsn, $config['username'] ?? null, $config['password'] ?? null);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return new self($pdo);
    }

    private static function buildMySQLDSN(array $config): string
    {
        return sprintf(
            'mysql:host=%s;dbname=%s',
            $config['host'] ?? 'localhost',
            $config['database'] ?? 'test'
        );
    }

    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    public function query(string $sql, array $bindings = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function execute(string $sql, array $bindings = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->rowCount();
    }

    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }
}
