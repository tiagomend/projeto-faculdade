<?php

declare(strict_types=1);

namespace App\Core;

use App\DAO\Contracts\TaskDAOInterface;
use App\DAO\Contracts\UserDAOInterface;
use App\DAO\TaskDAO;
use App\DAO\UserDAO;

/**
 * Factory: centraliza a criação dos DAOs e esconde suas dependências.
 */
final class DAOFactory
{
    public static function createUserDAO(): UserDAOInterface
    {
        return new UserDAO(self::connection());
    }

    public static function createTaskDAO(): TaskDAOInterface
    {
        return new TaskDAO(self::connection());
    }

    private static function connection(): \PDO
    {
        return Database::getInstance()->getConnection();
    }
}
