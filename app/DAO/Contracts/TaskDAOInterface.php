<?php

declare(strict_types=1);

namespace App\DAO\Contracts;

use App\Models\Task;

interface TaskDAOInterface
{
    /** @return Task[] */
    public function allByUser(int $userId): array;

    public function find(int $id, int $userId): ?Task;

    public function create(Task $task): void;

    public function update(Task $task): void;

    public function delete(int $id, int $userId): void;
}
