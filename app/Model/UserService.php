<?php
declare(strict_types=1);

namespace App\Model;

class UserService
{
    public function getCurrentUser(): string
    {
        return "Alice"; // later this could come from DB
    }
}
