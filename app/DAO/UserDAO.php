<?php

declare(strict_types=1);

namespace App\DAO;

use App\DAO\Contracts\UserDAOInterface;
use App\Models\User;
use PDO;

final class UserDAO implements UserDAOInterface
{
    public function __construct(private readonly PDO $connection)
    {
    }

    public function create(User $user): int
    {
        $sql = 'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)';
        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'name' => $user->name,
            'email' => $user->email,
            'password' => $user->password,
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function findByEmail(string $email): ?User
    {
        $statement = $this->connection->prepare(
            'SELECT id, name, email, password FROM users WHERE email = :email'
        );
        $statement->execute(['email' => $email]);

        $data = $statement->fetch();

        if ($data === false) {
            return null;
        }

        return new User(
            id: (int) $data['id'],
            name: $data['name'],
            email: $data['email'],
            password: $data['password']
        );
    }
}
