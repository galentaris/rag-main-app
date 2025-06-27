<?php

namespace App\DTO\Request\Auth;

class RegisterUserDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $password_confirmation,
        public int    $roleId,
    ) {}
}