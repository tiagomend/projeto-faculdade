<?php

declare(strict_types=1);

namespace App\DAO;

use App\DAO\Contracts\TaskDAOInterface;
use App\Models\Task;
use PDO;

final class TaskDAO implements TaskDAOInterface
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function allByUser(int $userId): array
    {
        $sql = 'SELECT id, user_id, title, description, status
                FROM tasks
                WHERE user_id = :user_id
                ORDER BY created_at DESC';

        $statement = $this->connection->prepare($sql);
        $statement->execute(['user_id' => $userId]);

        return array_map(
            fn (array $data): Task => $this->mapToTask($data),
            $statement->fetchAll()
        );
    }

    public function find(int $id, int $userId): ?Task
    {
        $sql = 'SELECT id, user_id, title, description, status
                FROM tasks
                WHERE id = :id AND user_id = :user_id';

        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        $data = $statement->fetch();

        return $data === false ? null : $this->mapToTask($data);
    }

    public function create(Task $task): void
    {
        $sql = 'INSERT INTO tasks (user_id, title, description, status)
                VALUES (:user_id, :title, :description, :status)';

        $statement = $this->connection->prepare($sql);
        $statement->execute($this->taskParameters($task));
    }

    public function update(Task $task): void
    {
        $sql = 'UPDATE tasks
                SET title = :title, description = :description, status = :status
                WHERE id = :id AND user_id = :user_id';

        $parameters = $this->taskParameters($task);
        $parameters['id'] = $task->id;

        $statement = $this->connection->prepare($sql);
        $statement->execute($parameters);
    }

    public function delete(int $id, int $userId): void
    {
        $statement = $this->connection->prepare(
            'DELETE FROM tasks WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    private function mapToTask(array $data): Task
    {
        return new Task(
            id: (int) $data['id'],
            userId: (int) $data['user_id'],
            title: $data['title'],
            description: $data['description'],
            status: $data['status']
        );
    }

    private function taskParameters(Task $task): array
    {
        return [
            'user_id' => $task->userId,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
        ];
    }
}
