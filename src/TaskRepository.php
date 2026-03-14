<?php

declare(strict_types=1);

namespace App;

use PDO;

final class TaskRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return list<string>
     */
    public function findIncompleteTitles(): array
    {
        $stmt = $this->pdo->query(
            'SELECT title FROM tasks WHERE is_done = FALSE ORDER BY id ASC'
        );

        return array_map(
            static fn (array $row): string => (string) $row['title'],
            $stmt->fetchAll()
        );
    }
}