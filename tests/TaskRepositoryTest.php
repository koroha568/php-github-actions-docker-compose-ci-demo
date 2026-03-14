<?php

declare(strict_types=1);

namespace Tests;

use App\TaskRepository;

final class TaskRepositoryTest extends DatabaseTestCase
{
    private TaskRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedTasks([
            ['title' => '買い物', 'is_done' => false],
            ['title' => '請求書を送る', 'is_done' => true],
            ['title' => 'ブログを書く', 'is_done' => false],
        ]);

        $this->repository = new TaskRepository($this->pdo);
    }

    public function testFindIncompleteTitlesReturnsOnlyTodoTasks(): void
    {
        $titles = $this->repository->findIncompleteTitles();

        $this->assertSame(['買い物', 'ブログを書く'], $titles);
    }

    public function testFindIncompleteTitlesStillReturnsTwoItems(): void
    {
        $titles = $this->repository->findIncompleteTitles();

        $this->assertCount(2, $titles);
    }
}