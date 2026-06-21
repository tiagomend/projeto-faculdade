<?php

declare(strict_types=1);

namespace App\DAO\Contracts;

use App\Models\User;

interface UserDAOInterface
{
    public function create(User $user): int;

    public function findByEmail(string $email): ?User;
}
