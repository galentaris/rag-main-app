<?php

namespace App\DTO\Auth;

class RegisterUserDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public int    $roleId,
    ) {}
}