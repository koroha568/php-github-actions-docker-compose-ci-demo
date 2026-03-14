<?php

declare(strict_types=1);

namespace Tests;

use PDO;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected PDO $pdo;

    protected function setUp(): void
    {
        parent::setUp();

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            getenv('APP_DB_HOST') ?: 'db',
            getenv('APP_DB_PORT') ?: '5432',
            getenv('APP_DB_NAME') ?: 'app_test'
        );

        $this->pdo = new PDO(
            $dsn,
            getenv('APP_DB_USER') ?: 'app',
            getenv('APP_DB_PASS') ?: 'app',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );

        $this->pdo->exec('TRUNCATE TABLE tasks RESTART IDENTITY');
    }

    /**
     * @param list<array{title: string, is_done: bool}> $tasks
     */
    protected function seedTasks(array $tasks): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO tasks (title, is_done) VALUES (:title, :is_done)'
        );

        foreach ($tasks as $task) {
            $stmt->bindValue(':title', $task['title'], PDO::PARAM_STR);
            $stmt->bindValue(':is_done', $task['is_done'], PDO::PARAM_BOOL);
            $stmt->execute();
        }
    }
}