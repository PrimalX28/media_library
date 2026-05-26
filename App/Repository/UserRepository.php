<?php

// namespace App\Repository;

// use App\Contract\UserRepositoryInterface;

// class UserRepository extends BaseRepository implements UserRepositoryInterface
// {
//     public function findByEmail(string $email): ?array
//     {
//         return $this->fetchOne('SELECT * FROM users WHERE email = ?',[$email]);
//     }
// }

namespace App\Repository;

use App\Contract\UserRepositoryInterface;
use PDO;

class UserRepository extends BaseRepository
implements UserRepositoryInterface
{
    protected string $table = 'users';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM {$this->table} WHERE email = ?",
            [$email]
        );
    }
}